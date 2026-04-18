<?php

use Adianti\Database\TRecord;

/**
 * Customer Active Record
 * @author  <your-name-here>
 */
class Pessoa extends TRecord
{
    const TABLENAME = 'pessoa';
    const PRIMARYKEY= 'id';
    const IDPOLICY =  'max'; // {max, serial}
    
    public function __construct($id = NULL)
    {
        parent::__construct($id);
        parent::addAttribute('nome');
        parent::addAttribute('endereco');
        parent::addAttribute('bairro');
        parent::addAttribute('telefone');
        parent::addAttribute('email');
        parent::addAttribute('id_cidade');

    }

    public function get_cidade()
{
    // Isso cria o vínculo: Uma pessoa pertence a uma Cidade
    return Cidade::find($this->id_cidade);
}
}
