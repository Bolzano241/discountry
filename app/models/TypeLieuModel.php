<?php
// Table type_lieu : Manger, Voir, Faire, Sortir
class TypeLieuModel
{
    public function lister(): array
    {
        return db()->query('SELECT id_type, libelle FROM type_lieu ORDER BY id_type')
                   ->fetchAll();
    }
}
