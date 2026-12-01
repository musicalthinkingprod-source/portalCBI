<?php

namespace App\Services;

use Google\Client as GoogleClient;
use Google\Service\Drive as GoogleDrive;
use Google\Service\Drive\DriveFile;

/**
 * Envoltura mínima sobre el SDK de Google para subir/descargar/borrar archivos
 * usando el service account del proyecto (el mismo de las fotos de estudiantes).
 *
 * Configuración (.env):
 *   GOOGLE_DRIVE_CREDENTIALS       Ruta al JSON del service account (relativa a base_path).
 *   GOOGLE_DRIVE_IMPERSONATE       (opcional) Correo del usuario de Workspace a suplantar.
 *                                  Necesario para subir a una carpeta de "Mi unidad", ya que
 *                                  el service account no tiene cuota propia. Requiere que el
 *                                  administrador habilite la delegación a nivel de dominio.
 */
class GoogleDriveService
{
    private ?GoogleDrive $service = null;

    private function service(): GoogleDrive
    {
        if ($this->service) {
            return $this->service;
        }

        $client = new GoogleClient();
        $client->setAuthConfig(base_path(env('GOOGLE_DRIVE_CREDENTIALS', 'storage/app/google/credentials.json')));
        // Alcance completo: crear en carpetas ajenas, leer y borrar lo subido.
        $client->addScope(GoogleDrive::DRIVE);

        // Suplantación (domain-wide delegation) para poder escribir en "Mi unidad".
        if ($subject = env('GOOGLE_DRIVE_IMPERSONATE')) {
            $client->setSubject($subject);
        }

        // Workaround SSL de Laragon en Windows (igual que fotos:sync).
        $cacert = 'C:/laragon/etc/ssl/cacert.pem';
        if (is_file($cacert)) {
            $client->setHttpClient(new \GuzzleHttp\Client(['verify' => $cacert]));
        }

        return $this->service = new GoogleDrive($client);
    }

    /**
     * Sube el contenido a la carpeta indicada y devuelve el ID del archivo creado.
     *
     * @throws \Throwable si la subida falla (para poder bloquear el envío).
     */
    public function subir(string $contenido, string $nombre, string $mime, string $folderId): string
    {
        $meta = new DriveFile([
            'name'    => $nombre,
            'parents' => [$folderId],
        ]);

        $archivo = $this->service()->files->create($meta, [
            'data'              => $contenido,
            'mimeType'          => $mime,
            'uploadType'        => 'multipart',
            'fields'            => 'id',
            'supportsAllDrives' => true,
        ]);

        return $archivo->getId();
    }

    /**
     * Devuelve el ID de la carpeta $nombre dentro de $padreId; si no existe la crea.
     * Así, llamarla dos veces nunca duplica carpetas.
     */
    public function carpeta(string $nombre, string $padreId): string
    {
        $q = sprintf(
            "name = '%s' and '%s' in parents and mimeType = 'application/vnd.google-apps.folder' and trashed = false",
            str_replace(["\\", "'"], ["\\\\", "\\'"], $nombre),
            $padreId
        );
        $existentes = $this->service()->files->listFiles([
            'q'                         => $q,
            'fields'                    => 'files(id)',
            'pageSize'                  => 1,
            'supportsAllDrives'         => true,
            'includeItemsFromAllDrives' => true,
        ]);
        if ($f = ($existentes->getFiles()[0] ?? null)) {
            return $f->getId();
        }

        $carpeta = $this->service()->files->create(new DriveFile([
            'name'     => $nombre,
            'mimeType' => 'application/vnd.google-apps.folder',
            'parents'  => [$padreId],
        ]), ['fields' => 'id', 'supportsAllDrives' => true]);

        return $carpeta->getId();
    }

    /** Cambia el nombre de un archivo o carpeta (el ID no cambia). */
    public function renombrar(string $fileId, string $nombre): void
    {
        $this->service()->files->update($fileId, new DriveFile(['name' => $nombre]), ['supportsAllDrives' => true]);
    }

    /** Descarga el contenido binario de un archivo de Drive. */
    public function contenido(string $fileId): string
    {
        $resp = $this->service()->files->get($fileId, [
            'alt'               => 'media',
            'supportsAllDrives' => true,
        ]);

        return (string) $resp->getBody()->getContents();
    }

    /** Elimina un archivo de Drive (usado para limpiar si el registro falla). */
    public function borrar(string $fileId): void
    {
        $this->service()->files->delete($fileId, ['supportsAllDrives' => true]);
    }

    /**
     * Lee metadatos de un archivo. Útil para verificar acceso y capacidades
     * (p. ej. capabilities.canEdit) antes de intentar moverlo.
     */
    public function metadatos(string $fileId, string $fields = 'id,name,parents,capabilities'): DriveFile
    {
        return $this->service()->files->get($fileId, [
            'fields'            => $fields,
            'supportsAllDrives' => true,
        ]);
    }

    /**
     * Copia un archivo (del que solo se tiene lectura) a una carpeta destino
     * propia, generando un archivo NUEVO cuyo dueño es la cuenta actual. Devuelve
     * el ID del nuevo archivo. Pensado para "traer" a la carpeta del portal los
     * soportes históricos alojados en una carpeta ajena de solo lectura.
     *
     * @throws \Throwable si no hay lectura en el origen o escritura en el destino.
     */
    public function copiar(string $fileId, string $destFolderId, ?string $nombre = null): string
    {
        $meta = new DriveFile(array_filter([
            'name'    => $nombre,
            'parents' => [$destFolderId],
        ]));

        $copia = $this->service()->files->copy($fileId, $meta, [
            'fields'            => 'id',
            'supportsAllDrives' => true,
        ]);

        return $copia->getId();
    }
}
