<?php

if (!function_exists('expandAbbreviation')) {
    function expandAbbreviation($abbr)
    {
        $dictionary = config('abbreviations');
        return $dictionary[$abbr] ?? $abbr; // Return original text if not found
    }
}

if (!function_exists('asset_versioned')) {
    /**
     * URL de un asset local con un parámetro de versión basado en la fecha de
     * modificación del archivo.
     *
     * El proyecto no tenía versionado de assets, así que el navegador seguía
     * sirviendo el CSS o el JS cacheados después de un cambio y hacía falta
     * recargar sin caché (Cmd+Shift+R) para ver los ajustes.
     */
    function asset_versioned($path)
    {
        $url = asset($path);
        $file = public_path($path);

        if (!is_file($file)) {
            return $url;
        }

        return $url . '?v=' . filemtime($file);
    }
}