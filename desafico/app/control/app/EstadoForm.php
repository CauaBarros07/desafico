<?php

use Adianti\Control\TPage;
use Adianti\Widget\Form\TEntry;
use Adianti\Widget\Form\TLabel;
use Adianti\Wrapper\BootstrapFormBuilder;
use Adianti\Control\TAction;
use Adianti\Widget\Dialog\TMessage;
use Adianti\Database\TTransaction;

class EstadoForm extends TPage
{
    private $form;
    
    function __construct()
    {
        parent::__construct();
        
        // 1. Cria o formulário
        $this->form = new BootstrapFormBuilder('form_estado');
        $this->form->setFormTitle('Cadastro de Estado');
        
        // 2. Cria os campos
        $id    = new TEntry('id');
        $sigla = new TEntry('sigla');
        $nome  = new TEntry('nome');
        
        // 3. Configurações dos campos
        $id->setEditable(FALSE);
        $id->setSize('100%');
        
        $sigla->setSize('100%');
        $sigla->setMaxLength(2); // Limita a 2 caracteres (Ex: SP, RJ)
        
        $nome->setSize('100%');
        
        // 4. Adiciona os campos ao formulário
        $this->form->addFields( [new TLabel('ID')], [$id] );
        $this->form->addFields( [new TLabel('Sigla (UF)')], [$sigla] );
        $this->form->addFields( [new TLabel('Nome do Estado')], [$nome] );
        
        // 5. Ações do formulário
        $this->form->addAction('Salvar', new TAction([$this, 'onSave']), 'fa:save green');
        $this->form->addAction('Novo', new TAction([$this, 'onClear']), 'fa:eraser blue');
        
        // Envelopa a página
        $vbox = new TVBox;
        $vbox->style = 'width: 100%';
        $vbox->add($this->form);

        parent::add($vbox);
    }

    public function onSave($param)
    {
        try {
            TTransaction::open('sample'); // Nome da sua conexão
            
            $this->form->validate();
            $data = $this->form->getData();
            
            $estado = new Estado;
            $estado->fromArray( (array) $data);
            $estado->store();
            
            TTransaction::close();
            
            new TMessage('info', 'Estado salvo com sucesso!');
            $this->form->setData($estado);
            
             TApplication::loadPage('PessoaList', 'onReload');
        } catch (Exception $e) {
            new TMessage('error', $e->getMessage());
            TTransaction::rollback();
        }
    }

    public function onEdit($param)
    {
        if (isset($param['id'])) {
            try {
                TTransaction::open('sample');
                $estado = new Estado($param['id']);
                $this->form->setData($estado);
                TTransaction::close();
            } catch (Exception $e) {
                new TMessage('error', $e->getMessage());
            }
        }
    }

    public function onClear()
    {
        $this->form->clear();
    }
}
