<?php

use Adianti\Control\TPage;
use Adianti\Widget\Form\TEntry;
use Adianti\Widget\Form\TLabel;
use Adianti\Widget\Wrapper\TDBCombo;
use Adianti\Wrapper\BootstrapFormBuilder;

class CidadeForm extends TPage
{
    private $form;

    function __construct()
    {
        parent::__construct();

        // 1. Cria o formulário
        $this->form = new BootstrapFormBuilder('form_cidade');
        $this->form->setFormTitle('Cadastro de Cidade');

        // 2. Cria os campos
        $id        = new TEntry('id');
        $nome      = new TEntry('nome');

        // Combo para selecionar o Estado (Lê da tabela 'estado')
        // Parâmetros: nome_campo, conexao, Model, chave, exibicao
        $id_estado = new TDBCombo('id_estado', 'sample', 'Estado', 'id', 'nome');

        // 3. Configurações
        $id->setEditable(FALSE);
        $id->setSize('100%');
        $nome->setSize('100%');
        $id_estado->setSize('100%');
        $id_estado->enableSearch(); // Permite buscar o estado digitando

        // 4. Adiciona os campos ao formulário
        $this->form->addFields([new TLabel('ID')], [$id]);
        $this->form->addFields([new TLabel('Estado')], [$id_estado]);
        $this->form->addFields([new TLabel('Nome da Cidade')], [$nome]);

        // 5. Ações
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
            TTransaction::open('sample');

            $this->form->validate();
            $data = $this->form->getData();

            $cidade = new Cidade;
            $cidade->fromArray((array) $data);
            $cidade->store();

            TTransaction::close();

            new TMessage('info', 'Cidade salva com sucesso!');
            $this->form->setData($cidade); // Mantém os dados na tela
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
                $cidade = new Cidade($param['id']);
                $this->form->setData($cidade);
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
