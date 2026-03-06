<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="row">
      <div class="col-12">
        <div class="card mb-6">
          <div class="user-profile-header-banner">
              <img src="../../assets/img/pages/profile-banner.png" alt="Banner image" class="rounded-top" />
          </div>
          <div class="user-profile-header d-flex flex-column flex-sm-row text-sm-start text-center mb-5">
              <div class="flex-shrink-0 mt-n2 mx-sm-0 mx-auto">
              <a class="modalButton" data-bs-toggle="modal" href="#modalku" data-src="{{ url('profile/uploadpoto') }}" title="Upload Profile">
              <img id="showimageprofile"
              src="{{ route('profile.getPoto') }}?rand={{ time() }}"
              alt="user image"
              class="d-block h-auto ms-0 ms-sm-5 rounded user-profile-img" />

              </a>
              </div>
              <div class="flex-grow-1 mt-4 mt-sm-12">
              <div
                  class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start mx-5 flex-md-row flex-column gap-6">
                  <div class="user-profile-info">
                  <h4 class="mb-2">{{ $user->name }} [{{ $user->email }}]</h4>
                  <ul  class="list-inline mb-0 d-flex align-items-center flex-wrap justify-content-sm-start justify-content-center gap-4">
                      @if (Auth::user()->role == 'supervisor')
                        <li class="list-inline-item">
                          Jabatan : Supervisor
                        </li>
                      @endif
                      <li class="list-inline-item">
                        <i class="ri-user-line me-2 ri-24px"></i><span class="fw-medium">Level : @if (Auth::user()->role == 'supervisor') Supervisor @else {{ ucfirst(Auth::user()->role) }} @endif</span>
                      </li>
                      <li class="list-inline-item">
                      <i class="ri-calendar-line me-2 ri-24px"></i>
                      <span class="fw-medium"> Bergabung {{ \Carbon\Carbon::parse($user->created_at)->format('Y-m-d H:i:s') }}</span>
                      </li>
                  </ul>
                  </div>
                  <a href="javascript:void(0)" class="btn btn-primary">
                  <i class="ri-user-follow-line ri-16px me-2"></i>Terakhir Login {{ $user->last_login }}
                  </a>
              </div>
            </div>
          </div>
        </div>

        @if (Auth::user()->role == 'pegawai')
          <div class="col-lg-4 order-lg-2 mb-6">
            <div class="card">
                <div class="list-group list-group-flush">
                  {{-- <div class="list-group-item">
                      <div class="d-flex align-items-center mb-2">
                          <div class="avatar flex-shrink-0 me-3">
                              <span class="avatar-initial rounded-3 bg-label-info"><i class="ri-check-line text-info ri-24px"></i></span>
                          </div>
                          <div class="media-body ml-3">
                              <a href="{{ route() }}" class="stretched-link h6 mb-1">Lihat Log Harian</a>
                              <p class="mb-0 text-sm">Informasi log harian</p>
                          </div>
                      </div>
                  </div> --}}
                  <div class="list-group-item">
                      <div class="d-flex align-items-center mb-2">
                          <div class="avatar flex-shrink-0 me-3">
                              <span class="avatar-initial rounded-3 bg-label-info"><i class="ri-news-line text-info ri-24px"></i></span>
                          </div>
                          <div class="media-body ml-3">
                              <a href="{{ route('kehadiran.index') }}" class="stretched-link h6 mb-1">Lihat Kehadiran</a>
                              <p class="mb-0 text-sm">Informasi kehadiran</p>
                          </div>
                      </div>
                  </div>
                </div>
            </div>
          </div>
        @endif
      </div>
    </div>
    <!--/ Header -->
    <div class="container-xxl flex-grow-1 container-p-y">
      <div class="row">
        <!-- Navigation -->
        <div class="col-lg-3 col-md-4 col-12 mb-md-0 mb-4">
          <div class="d-flex justify-content-between flex-column nav-align-left mb-2 mb-md-0">
            <ul class="nav nav-pills flex-column flex-nowrap">
              <li class="nav-item">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#profile">
                  <i class="ri-bank-card-line me-2"></i>
                  <span class="align-middle">Profil</span>
                </button>
              </li>
              <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#updatepassword">
                  <i class="ri-lock-line me-2"></i>
                  <span class="align-middle">Kata Sandi</span>
                </button>
              </li>
              
            </ul>
            
          </div>
        </div>
        <!-- /Navigation -->

        <!-- FAQ's -->
        <div class="col-lg-9 col-md-8 col-12">
          <div class="tab-content p-0">
            <div class="tab-pane fade show active" id="profile" role="tabpanel">
              <div class="d-flex mb-4 gap-4">
                <div class="avatar avatar-md">
                  <div class="avatar-initial bg-label-primary rounded-4">
                    <i class="ri-bank-card-line ri-30px"></i>
                  </div>
                </div>
                <div>
                  <h5 class="mb-0">
                    <span class="align-middle">Profil</span>
                  </h5>
                  <span>Informasi Akun</span>
                </div>
              </div>
              <div id="accordionPayment" class="accordion">
                <div class="accordion-item active">
                  <h2 class="accordion-header">
                    <button
                      class="accordion-button"
                      type="button"
                      data-bs-toggle="collapse"
                      aria-expanded="true"
                      data-bs-target="#accordionPayment-1"
                      aria-controls="accordionPayment-1">
                      @if (Auth::user()->role == 'supervisor')
                        Profil Supervisor
                      @else
                        Profil Nama
                      @endif
                    </button>
                  </h2>

                  <div id="accordionPayment-1" class="accordion-collapse collapse show">
                    <div class="accordion-body">
                    @if(Auth::user()->role == "admin")
                      <form method="post" class="ajax-form" action="{{ url('profile/update/' . Auth::user()->id) }}">
                          @csrf
                          @method('PUT')
                          <!-- General information -->
                          <div class="row">
                              <div class="col">
                                  <div class="form-group form-floating form-floating-outline mb-6">
                                      <input class="form-control" type="text" name="nama" value="{{ $user->name }}">
                                      <label class="form-control-label">Nama Lengkap</label>
                                  </div>
                              </div>
                          </div>
                          <hr />
                          
                          <!-- Save changes buttons -->
                          <x-button type="submit" class="btn-sm btn-primary" id="btnSubmit_nama-pengguna">
                              <i class="ri-save-line me-2"></i>
                              Simpan
                          </x-button>
                      </form>
                    @elseif (Auth::user()->role == "supervisor") 
                      @if(!isset($user) || empty($user->tim_kerja_id))
                          <div class="alert alert-warning" style="margin-bottom: 30px;">
                            <strong><i class="ri-error-warning-line me-2"></i>Penting!</strong>
                            <span class="alert-content">Mohon untuk melengkapi profil terlebih dahulu sebelum memulai aktifitas lain!</span>
                          </div>
                      @endif
                      <form method="post" class="ajax-form" action="{{ url('profile/update/' . Auth::user()->id) }}">
                          @csrf
                          @method('PUT')
                          <!-- General information -->
                          <div class="row">
                          <div class="col-md-6">
                              <div class="form-group form-floating form-floating-outline mb-6">
                                <input class="form-control" type="text" name="nama" value="{{ $user->name }}">
                                <label class="form-control-label">Nama Lengkap</label>
                              </div>
                          </div>
                          <div class="col-md-6">
                              <div class="form-group form-floating form-floating-outline mb-6">
                              <input class="form-control" type="text" name="nidn" value="{{ $user->nidn ?? ($dpl->nidn ?? '') }}">
                              <label class="form-control-label">NIDN / NIP</label>
                              </div>
                          </div>
                          </div>
                          <div class="row">
                            <div class="col">
                                <div class="form-group form-floating form-floating-outline mb-6">
                                <select class="form-control" id="select2" name="tim_kerja" data-toggle="select">
                                  <option value="" selected>-- Pilih --</option>
                                    @if($tim_kerja)
                                        @foreach($tim_kerja as $row)
                                            <option value="{{$row->id}}" @if( auth()->user()->tim_kerja_id == $row->id) selected @endif>{{$row->timkerja}}</option>
                                        @endforeach
                                    @endif
                                </select>
                                <label class="form-control-label">Tim Kerja</label>
                                </div>
                            </div>
                          </div>
                          
                          <div class="row">
                            <div class="col">
                                <div class="form-group form-floating form-floating-outline mb-6">
                                  <input class="form-control" type="email" name="email" placeholder="Email" value="{{ $user->email }}">
                                  <label class="form-control-label">Email</label>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group form-floating form-floating-outline mb-6">
                                  <input class="form-control" type="phone" name="phone" placeholder="nomor HP" value="{{ $user->phone }}">
                                  <label class="form-control-label">Nomor Telepon</label>
                                </div>
                            </div>
                          </div>
                          <hr />
                          
                          <!-- Save changes buttons -->
                          <x-button type="submit" id="btnSubmit_profil-dpl">
                              <i class="ri-save-line me-2"></i>
                              Simpan
                          </x-button>
                      </form>
                    @else
                      <form method="post" class="ajax-form" action="{{ url('profile/update/' . Auth::user()->id) }}">
                        @csrf
                        @method('PUT')
                        <!-- General information -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="input-group input-group-merge mb-6">
                                    <span id="basic-icon-default-fullname2" class="input-group-text"><i class="ri-user-line"></i></span>
                                    <div class="form-floating form-floating-outline">
                                        <input class="form-control" type="text" name="nama" value="{{ $pegawai->name ?? '-' }}">
                                        <label class="form-control-label">Nama Lengkap</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group form-floating form-floating-outline mb-6">
                                <select class="form-control" id="select2" name="jabatan" data-toggle="select">
                                  <option value="" selected>-- Pilih --</option>
                                  @if(isset($jabatan))
                                      @foreach($jabatan as $item)
                                          <option value="{{$item->id}}" @if(isset($pegawai) && $pegawai->jabatan_id == $item->id) selected @endif>{{$item->jabatan}}</option>
                                      @endforeach
                                  @endif
                                </select>
                                <label class="form-control-label">Jabatan</label>
                                </div>
                            </div>
                        </div>
                        <div class="input-group input-group-merge mb-6">
                            <span id="basic-icon-default-email2" class="input-group-text"><i class="ri-mail-fill"></i></span>
                            <div class="form-floating form-floating-outline">
                              <input type="text" name="email" value="{{ $pegawai->email ?? '' }}" id="basic-icon-default-email" class="form-control" placeholder="email@example.com" aria-label="email@example.com" aria-describedby="basic-icon-default-email2">
                              <label for="basic-icon-default-email">Email</label>
                            </div>
                        </div>
                        <div class="input-group input-group-merge mb-6">
                            <span id="basic-icon-default-phone2" class="input-group-text"><i class="ri-phone-fill"></i></span>
                            <div class="form-floating form-floating-outline">
                            <input type="text" name="phone" value="{{ $pegawai->phone ?? '' }}" id="basic-icon-default-phone" class="form-control phone-mask" placeholder="+62 " aria-label="+62 " aria-describedby="basic-icon-default-phone2">
                            <label for="basic-icon-default-phone">Nomor Telepon</label>
                            </div>
                        </div>
                        <hr />
                        
                        <!-- Save changes buttons -->
                        <x-button type="submit" id="btnSubmit_form-update" class="btn-primary">
                            <i class="ri-save-3-line ri-lg me-2"></i>
                            Simpan
                        </x-button>
                    </form>
                    @endif   
                    </div>
                  </div>
                </div>

              </div>
            </div>
            <div class="tab-pane fade" id="updatepassword" role="tabpanel">
              <div class="d-flex mb-4 gap-4 align-items-center">
                <div class="avatar avatar-md">
                  <span class="avatar-initial bg-label-primary rounded-4">
                    <i class="ri-lock-line ri-30px"></i>
                  </span>
                </div>
                <div>
                  <h5 class="mb-0">
                    <span class="align-middle">Kata Sandi</span>
                  </h5>
                  <span>Kelola Kata Sandi</span>
                </div>
              </div>
              <div id="accordionDelivery" class="accordion">
                <div class="accordion-item active">
                  <h2 class="accordion-header">
                    <button
                      class="accordion-button"
                      type="button"
                      data-bs-toggle="collapse"
                      aria-expanded="true"
                      data-bs-target="#accordionDelivery-1"
                      aria-controls="accordionDelivery-1">
                      Lengkapi Isian dengan benar
                    </button>
                  </h2>
                  <div id="accordionDelivery-1" class="accordion-collapse collapse show">
                    <div class="accordion-body">
                      <form method="post" id="form-updatepassword" class="ajax-form" action="{{ url('setting/update') }}">
                        @csrf
                        @method('PUT')
                        <div class="form-group form-floating form-floating-outline mb-6 mt-5">
                            <input type="text" name="plama" class="form-control">
                            <label for="plama">Masukan Password Lama</label>
                        </div>
                        <div class="row">
                          <div class="form-group form-floating form-floating-outline col mb-6">
                              <input type="password" name="pbaru" class="form-control">
                              <label for="pbaru">Password Baru</label>
                          </div>
                          <div class="form-group form-floating form-floating-outline col mb-6">
                          <input type="password" name="pbaruulangi" class="form-control">
                              <label for="pbaruulangi">Ulangi Password Baru</label>
                          </div>
                        </div>
                        <x-button type="submit" class="btn-primary" id="btnSubmit_kata-sandi">
                            <i class="ri-save-line me-2"></i>
                            Simpan
                        </x-button>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- /FAQ's -->
      </div>
    
    </div>
    <!--/ Content -->
</div>