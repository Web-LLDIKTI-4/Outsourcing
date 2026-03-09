<?php

if (! function_exists('deleteButton')) {
    /**
     * Generate delete button HTML for DataTables using x-button component
     *
     * @param  string|int  $id  ID record yang akan dihapus
     * @param  string  $url  URL endpoint destroy (tanpa ID)
     * @param  string  $tableId  ID DataTable untuk reload setelah hapus
     * @param  string|null  $idField  Nama field ID untuk request (null = auto dari url, e.g. kecamatan/destroy -> id_kecamatan)
     * @param  string  $method  HTTP method (default: DELETE)
     * @param  string  $icon  Icon class (default: ri-delete-bin-line)
     * @return string
     */
    function deleteButton($id, $url, $tableId, $idField = null, $method = 'DELETE', $icon = 'ri-delete-bin-line')
    {
        // Auto-detect idField dari URL jika tidak disediakan
        // e.g. kecamatan/destroy -> id_kecamatan, mahasiswa/destroy -> id_mahasiswa
        if ($idField === null) {
            $urlParts = explode('/', trim($url, '/'));
            $resource = $urlParts[0] ?? 'id';
            $idField = 'id_'.$resource;
        }

        return view('components.button', [
            'class' => 'btn-danger',
            'icon' => $icon,
            'title' => 'Hapus',
            'deleteId' => $id,
            'deleteUrl' => $url,
            'deleteTable' => $tableId,
            'deleteMethod' => $method,
            'deleteIdField' => $idField,
            'type' => 'link',
            'route' => 'javascript:void(0)',
            'slot' => '',
        ])->render();
    }
}

if (! function_exists('editButton')) {
    /**
     * Generate edit button HTML for DataTables (modal) using x-button component
     *
     * @param  string  $url  URL untuk load form edit
     * @param  string  $title  Title button
     * @param  string  $icon  Icon class (default: ri-edit-box-line)
     * @param  string  $modal  Modal ID (default: modalku)
     * @return string
     */
    function editButton($url, $title = 'Edit', $icon = 'ri-edit-box-line', $modal = 'modalku')
    {
        return view('components.button', [
            'class' => 'btn-warning',
            'icon' => $icon,
            'title' => $title,
            'modal' => $modal,
            'modalSrc' => $url,
            'type' => 'button',
            'route' => 'javascript:void(0)',
            'slot' => '',
        ])->render();
    }
}

if (! function_exists('viewButton')) {
    /**
     * Generate view button HTML for DataTables - navigates to another page
     *
     * @param  string  $url  URL tujuan
     * @param  string  $title  Title button
     * @param  string  $icon  Icon class (default: ri-eye-line)
     * @return string
     */
    function viewButton($url, $title = 'Lihat Data', $icon = 'ri-eye-line')
    {
        return view('components.button', [
            'class' => 'btn-info',
            'icon' => $icon,
            'title' => $title,
            'type' => 'link',
            'route' => $url,
            'slot' => '',
        ])->render();
    }
}

if (! function_exists('actionButtons')) {
    /**
     * Generate action buttons wrapper
     *
     * @param  string  ...$buttons  Button HTML strings
     * @return string
     */
    function actionButtons(...$buttons)
    {
        return '<div class="d-flex gap-1">'.implode(' ', $buttons).'</div>';
    }
}

if (! function_exists('formatText')) {
    /**
     * Format text: strip HTML tags, decode entities, trim whitespace
     *
     * @param  string|null  $text  Text to format
     * @param  int|null  $limit  Optional character limit for truncation
     * @param  string  $suffix  Suffix when truncated (default: '...')
     * @param  bool  $htmlOutput  Convert newlines to <br> for HTML display (default: true)
     * @return string
     */
    function formatText($text, $limit = null, $suffix = '...', $htmlOutput = true)
    {
        if (empty($text)) {
            return '-';
        }
        
        // Strip HTML tags
        $text = strip_tags($text);
        
        // Decode HTML entities
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        
        // Trim whitespace
        $text = trim($text);
        
        // Truncate if limit specified
        if ($limit && mb_strlen($text) > $limit) {
            $text = mb_substr($text, 0, $limit) . $suffix;
        }
        
        // Convert newlines to <br> for HTML display (skip for Excel/plain text export)
        if ($htmlOutput) {
            $text = nl2br($text);
        }
        
        return $text;
    }
}

if (! function_exists('formatDate')) {
    /**
     * Format date to Indonesian format
     *
     * @param  string|null  $date  Date to format
     * @param  string  $format  Output format (default: 'd M Y')
     * @return string
     */
    function formatDate($date, $format = 'd M Y')
    {
        if (empty($date)) {
            return '-';
        }
        
        try {
            return \Carbon\Carbon::parse($date)->translatedFormat($format);
        } catch (\Exception $e) {
            return $date;
        }
    }
}

if (! function_exists('formatDateTime')) {
    /**
     * Format datetime to Indonesian format
     *
     * @param  string|null  $datetime  Datetime to format
     * @param  string  $format  Output format (default: 'd M Y H:i')
     * @return string
     */
    function formatDateTime($datetime, $format = 'd M Y H:i')
    {
        if (empty($datetime)) {
            return '-';
        }
        
        try {
            return \Carbon\Carbon::parse($datetime)->translatedFormat($format);
        } catch (\Exception $e) {
            return $datetime;
        }
    }
}

if (! function_exists('formatNumber')) {
    /**
     * Format number with thousand separator
     *
     * @param  int|float|null  $number  Number to format
     * @param  int  $decimals  Decimal places (default: 0)
     * @param  string  $decSeparator  Decimal separator (default: ',')
     * @param  string  $thousandsSeparator  Thousands separator (default: '.')
     * @return string
     */
    function formatNumber($number, $decimals = 0, $decSeparator = ',', $thousandsSeparator = '.')
    {
        if ($number === null || $number === '') {
            return '-';
        }
        
        return number_format($number, $decimals, $decSeparator, $thousandsSeparator);
    }
}

if (! function_exists('formatCurrency')) {
    /**
     * Format number as Indonesian Rupiah
     *
     * @param  int|float|null  $amount  Amount to format
     * @param  bool  $withPrefix  Include 'Rp' prefix (default: true)
     * @return string
     */
    function formatCurrency($amount, $withPrefix = true)
    {
        if ($amount === null || $amount === '') {
            return '-';
        }
        
        $formatted = number_format($amount, 0, ',', '.');
        
        return $withPrefix ? 'Rp ' . $formatted : $formatted;
    }
}

if (! function_exists('formatPhone')) {
    /**
     * Format phone number with dashes
     *
     * @param  string|null  $phone  Phone number
     * @return string
     */
    function formatPhone($phone)
    {
        if (empty($phone)) {
            return '-';
        }
        
        // Remove non-numeric characters
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // Format based on length
        if (strlen($phone) >= 10) {
            return substr($phone, 0, 4) . '-' . substr($phone, 4, 4) . '-' . substr($phone, 8);
        }
        
        return $phone;
    }
}

if (! function_exists('truncateText')) {
    /**
     * Truncate text with word boundary
     *
     * @param  string|null  $text  Text to truncate
     * @param  int  $limit  Character limit (default: 100)
     * @param  string  $suffix  Suffix when truncated (default: '...')
     * @return string
     */
    function truncateText($text, $limit = 100, $suffix = '...')
    {
        if (empty($text)) {
            return '-';
        }
        
        $text = strip_tags($text);
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/\s+/', ' ', trim($text));
        
        if (mb_strlen($text) <= $limit) {
            return $text;
        }
        
        // Find last space within limit
        $truncated = mb_substr($text, 0, $limit);
        $lastSpace = mb_strrpos($truncated, ' ');
        
        if ($lastSpace !== false) {
            $truncated = mb_substr($truncated, 0, $lastSpace);
        }
        
        return $truncated . $suffix;
    }
}

/*
|--------------------------------------------------------------------------
| Response Helpers
|--------------------------------------------------------------------------
| Helper functions untuk response JSON yang konsisten
*/

if (! function_exists('responseSuccess')) {
    /**
     * Return success JSON response
     *
     * @param  string  $message  Pesan sukses
     * @param  array  $data  Data tambahan (optional)
     * @param  int  $code  HTTP status code (default: 200)
     * @return \Illuminate\Http\JsonResponse
     */
    function responseSuccess($message = 'Berhasil', $data = [], $code = 200)
    {
        return response()->json(array_merge([
            'success' => true,
            'message' => $message,
        ], $data), $code);
    }
}

if (! function_exists('responseError')) {
    /**
     * Return error JSON response
     *
     * @param  string  $message  Pesan error
     * @param  array  $errors  Validation errors (optional)
     * @param  int  $code  HTTP status code (default: 200)
     * @return \Illuminate\Http\JsonResponse
     */
    function responseError($message = 'Gagal', $errors = [], $code = 200)
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if (! empty($errors)) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $code);
    }
}

if (! function_exists('responseWarning')) {
    /**
     * Return warning JSON response
     *
     * @param  string  $message  Pesan warning
     * @param  int  $code  HTTP status code (default: 200)
     * @return \Illuminate\Http\JsonResponse
     */
    function responseWarning($message = 'Perhatian', $code = 200)
    {
        return response()->json([
            'success' => false,
            'warning' => true,
            'message' => $message,
        ], $code);
    }
}
