<form method="post" id="form-file-upload" class="ajax-upload" action="{{ route('profile.prosesUploadFoto', Auth::user()->id) }}" data-reload-target="none">
    @csrf
    @method('PUT')

    <div class="form-floating form-floating-outline mb-6">
        <input class="form-control" type="file" id="formValidationFile" name="file_upload" accept="image/jpeg,image/png,image/jpg">
        <label for="file_upload">Profile Pic</label>
    </div>
    <!-- Save changes buttons -->
    <x-button type="submit" id="btnSubmit_profil-foto" class="btn-primary">
        <i class="ri-save-line me-2"></i>
        Simpan
    </x-button>
</form>

<script>
    // Custom handler for profile photo upload result
    $('#form-file-upload').on('submit', function(e) {
        // Let the ajax-upload handler process the form
        // Then refresh the profile image on success
        var form = $(this);
        var originalSuccess = null;
        
        // Wait a bit and attach a listener to the ajax success
        setTimeout(function() {
            $(document).ajaxSuccess(function(event, xhr, settings) {
                if (settings.url === form.attr('action')) {
                    try {
                        var response = JSON.parse(xhr.responseText);
                        if (response.success) {
                            // Refresh the profile image with cache busting
                            var profileImg = $('#showimageprofile, .user-profile-img');
                            var currentSrc = profileImg.attr('src').split('?')[0];
                            profileImg.attr('src', currentSrc + '?rand=' + new Date().getTime());
                        }
                    } catch(e) {
                        console.log('Profile image refresh error:', e);
                    }
                    // Unbind this handler after first use
                    $(document).off('ajaxSuccess');
                }
            });
        }, 100);
    });
</script>