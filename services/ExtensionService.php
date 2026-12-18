<?php
namespace services;

use models\Extension;
use models\ExtensionDAO;

class ExtensionService
{
    private ExtensionDAO $extensionDAO;

    public function __construct()
    {
        $this->extensionDAO = new ExtensionDAO();
    }

    /** @return Extension[] */
    public function getAllExtensions(): array
    {
        $extensions = [];
        foreach ($this->extensionDAO->getAll() as $data) {
            $extensions[] = new Extension($data);
        }
        return $extensions;
    }

    public function getExtensionByID(int $id): Extension
    {
        return new Extension($this->extensionDAO->getByID($id)); // lève l'exception si introuvable
    }

    public function createExtension(array $data): bool
    {
        // Les classes keyrune sont en minuscules (ex : ss-dmu), on normalise le code
        $data['code'] = strtolower(trim($data['code']));

        $extension = new Extension($data);
        return $this->extensionDAO->create($extension) > 0;
    }
}