<?php
namespace models;

use Exception;
use PDO;

class ExtensionDAO extends BasePDODAO
{
    public function getAll(): array
    {
        $sql = 'select * from extensions order by name';
        $result = $this->execRequest($sql);
        return $result->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByID(int $id): array
    {
        $sql = 'select * from extensions where id = ?';
        $result = $this->execRequest($sql, [$id]);
        $extension = $result->fetch(PDO::FETCH_ASSOC);

        if ($extension === false) {
            throw new Exception("Aucune extension trouvée avec l'id " . $id);
        }
        return $extension;
    }

    public function create(Extension $extension): int
    {
        $sql = 'insert into extensions (name, code) values (?, ?)';
        $result = $this->execRequest($sql, [
            $extension->getName(),
            $extension->getCode(),
        ]);
        return $result->rowCount();
    }
}
?>