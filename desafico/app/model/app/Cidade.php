<?php

use Adianti\Database\TRecord;

/**
 * Customer Active Record
 * @author  <your-name-here>
 */
class Cidade extends TRecord
{
    const TABLENAME = 'cidade';
    const PRIMARYKEY = 'id';
    const IDPOLICY =  'max'; // {max, serial}

    public function __construct($id = NULL)
    {
        parent::__construct($id);
        parent::addAttribute('nome');
        parent::addAttribute('id_estado');
    }

    public function get_estado()
    {
        // Isso cria o vínculo: Uma pessoa pertence a uma Cidade
        return Estado::find($this->id_estado);
    }
    public function get_nome_formatado()
    {
        // Retorna "Nome da Cidade - UF"
        return "{$this->nome} - {$this->estado->sigla}";
    }
}
