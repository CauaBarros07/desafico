<?php

use Adianti\Control\TPage;

class PessoaForm extends TPage
{
    private $form;

    function __construct()
    {
        parent::__construct();

        // 1. Cria o formulário
        $this->form = new BootstrapFormBuilder('form_pessoa');
        $this->form->setFormTitle('Cadastro de Pessoa');

        // 2. Cria os campos (usando os nomes exatos dos atributos)
        $id       = new TEntry('id');
        $nome     = new TEntry('nome');
        $endereco = new TEntry('endereco');
        $bairro   = new TEntry('bairro');
        $telefone = new TEntry('telefone');
        $email    = new TEntry('email');
        $id_cidade = new TDBCombo('id_cidade', 'sample', 'Cidade', 'id', 'nome_formatado');
        

        // 3. Configurações básicas
        $id->setEditable(FALSE);
        $id->setSize('100%');
        $nome->setSize('100%');
        $email->setSize('100%');
        $id_cidade->setSize('100%');
        $id_cidade->enableSearch();

        // 4. Adiciona os campos no formulário (Organizados em linhas)
        $this->form->addFields([new TLabel('ID')], [$id]);
        $this->form->addFields([new TLabel('Nome')], [$nome]);
        $this->form->addFields([new TLabel('Endereço')], [$endereco], [new TLabel('Bairro')], [$bairro]);
        $this->form->addFields([new TLabel('Telefone')], [$telefone], [new TLabel('E-mail')], [$email]);
        $this->form->addFields( [new TLabel('Cidade')], [$id_cidade] );

        // 5. Define as ações do formulário
        $this->form->addAction('Salvar', new TAction([$this, 'onSave']), 'fa:save green');
        $this->form->addAction('Limpar', new TAction([$this, 'onClear']), 'fa:eraser red');

        // Envelopa a página
        $vbox = new TVBox;
        $vbox->style = 'width: 100%';
        $vbox->add($this->form);

        parent::add($vbox);
    }

    /**
     * Carrega os dados quando vem da Grid (Editar)
     */
    public function onEdit($param)
    {
        if (isset($param['id'])) {
            try {
                TTransaction::open('sample');
                $pessoa = new Pessoa($param['id']);
                $this->form->setData($pessoa);
                TTransaction::close();
            } catch (Exception $e) {
                new TMessage('error', $e->getMessage());
            }
        }
    }

    /**
     * Salva os dados no banco
     */
    public function onSave($param)
    {
        try {
            TTransaction::open('sample');

            $this->form->validate(); // Validação básica

            $pessoa = new Pessoa;
            $data = $this->form->getData();
            $pessoa->fromArray((array) $data);
            $pessoa->store(); // Se tiver ID faz UPDATE, se não tiver faz INSERT

            TTransaction::close();

            new TMessage('info', 'Registro salvo com sucesso!');

            // Redireciona de volta para a listagem
            TApplication::loadPage('PessoaList', 'onReload');
        } catch (Exception $e) {
            new TMessage('error', $e->getMessage());
            TTransaction::rollback();
        }
    }

    public function onClear($param)
    {
        $this->form->clear();
    }
}
