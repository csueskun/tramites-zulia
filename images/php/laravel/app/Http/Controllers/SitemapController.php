<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Páginas públicas de la aplicación, que son las que un buscador puede
     * indexar sin sesión iniciada. Las que exigen autenticación (inicio de
     * usuario, administración, radicador) no se incluyen.
     *
     * Cada entrada: ruta, vista Blade, prioridad y frecuencia de cambio.
     */
    private const PAGINAS = [
        ['/login', 'auth.login', '1.0', 'monthly'],
        ['/portafolio', 'portfolio', '0.9', 'weekly'],
        ['/usuarios/nuevo', 'auth.new-user', '0.8', 'monthly'],
        ['/mapa-del-sitio', 'util.mapa-del-sitio', '0.8', 'monthly'],
        ['/terminos-condiciones', 'util.terminos-condiciones', '0.5', 'yearly'],
        ['/forgot-password', 'auth.forgot-password', '0.5', 'yearly'],
        ['/usuarios/verificar', 'auth.verify-email', '0.5', 'yearly'],
    ];

    /**
     * Mapa del sitio en formato XML (CC12).
     *
     * Se genera en cada petición para que las URL absolutas se armen con
     * APP_URL del entorno y no haya que mantener un archivo estático que se
     * queda desactualizado.
     */
    public function sitemap(): Response
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;

        foreach (self::PAGINAS as [$ruta, $vista, $prioridad, $frecuencia]) {
            $xml .= '  <url>' . PHP_EOL;
            $xml .= '    <loc>' . e(url($ruta)) . '</loc>' . PHP_EOL;

            $ultimaModificacion = $this->ultimaModificacion($vista);
            if ($ultimaModificacion !== null) {
                $xml .= '    <lastmod>' . $ultimaModificacion . '</lastmod>' . PHP_EOL;
            }

            $xml .= '    <changefreq>' . $frecuencia . '</changefreq>' . PHP_EOL;
            $xml .= '    <priority>' . $prioridad . '</priority>' . PHP_EOL;
            $xml .= '  </url>' . PHP_EOL;
        }

        $xml .= '</urlset>' . PHP_EOL;

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }

    /**
     * robots.txt con la referencia al mapa del sitio.
     */
    public function robots(): Response
    {
        $contenido = implode(PHP_EOL, [
            'User-agent: *',
            'Disallow:',
            '',
            'Sitemap: ' . url('/sitemap.xml'),
            '',
        ]);

        return response($contenido, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }

    /**
     * Fecha de última modificación de la vista, en formato ISO 8601.
     */
    private function ultimaModificacion(string $vista): ?string
    {
        $archivo = resource_path('views/' . str_replace('.', '/', $vista) . '.blade.php');

        if (!is_file($archivo)) {
            return null;
        }

        return date('c', filemtime($archivo));
    }
}
