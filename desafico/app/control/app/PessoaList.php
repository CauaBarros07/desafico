<?php

use Adianti\Control\TPage;

/**
 * DatagridBootstrapView
 *
 * @version    1.0
 * @package    samples
 * @subpackage tutor
 * @author     Pablo Dall'Oglio
 * @copyright  Copyright (c) 2006 Adianti Solutions Ltd. (http://www.adianti.com.br)
 * @license    https://adiantiframework.com.br/license-tutor
 */
class PessoaList extends TPage
{
    private $datagrid;

    public function __construct()
    {
        parent::__construct();

        // creates one datagrid
        $this->datagrid = new BootstrapDatagridWrapper(new TDataGrid);
        $this->datagrid->enablePopover('Details', '<b>Id:</b> {id} <br> <b>nome:</b> {nome} <br> <b>endereco:</b> {endereco} <br> <b>bairro:</b> {bairro}');

        // create the datagrid columns
        $id       = new TDataGridColumn('id',    'id',    'center', '10%');
        $nome       = new TDataGridColumn('nome',    'nome',    'left',   '10%');
        $endereco       = new TDataGridColumn('endereco',    'endereco',    'left',   '10%');
        $bairro      = new TDataGridColumn('bairro',   'bairro',   'left',   '10%');
        $telefone = new TDataGridColumn('telefone', 'telefone', 'left',   '10%');
        $email    = new TDataGridColumn('email',   'email',   'left',   '10%');
        $cidade = new TDataGridColumn('cidade->nome', 'Cidade', 'left', '10%');
        $estado = new TDataGridColumn('cidade->estado->nome', 'Estado', 'left', '10%');


        // add the columns to the datagrid, with actions on column titles, passing parameters
        $this->datagrid->addColumn($id,   new TAction([$this, 'onColumnAction'], ['column' => 'id']));
        $this->datagrid->addColumn($nome,   new TAction([$this, 'onColumnAction'], ['column' => 'nome']));
        $this->datagrid->addColumn($endereco,   new TAction([$this, 'onColumnAction'], ['column' => 'endereco']));
        $this->datagrid->addColumn($bairro,  new TAction([$this, 'onColumnAction'], ['column' => 'bairro']));
        $this->datagrid->addColumn($telefone, new TAction([$this, 'onColumnAction'], ['column' => 'telefone']));
        $this->datagrid->addColumn($email, new TAction([$this, 'onColumnAction'], ['column' => 'email'])); //
        $this->datagrid->addColumn($cidade,   new TAction([$this, 'onColumnAction'], ['column' => 'cidade']));
        $this->datagrid->addColumn($estado,   new TAction([$this, 'onColumnAction'], ['column' => 'estado']));

        $id->title  = 'Here is the id';
        $nome->title  = 'Here is the nome';
        $endereco->title  = 'Here is the endereco';
        $bairro->title = 'Here is the bairro';
        $telefone->title = 'Here is the telefone';
        $email->title = 'Here is the email';
        $cidade->title = 'Here is the cidade';
        $estado->title = 'Here is the estado';


        // creates two datagrid actions
        $action1 = new TDataGridAction([$this, 'onPessoa'],   ['id' => '{id}',  'nome' => '{nome}']);
        $action2 = new TDataGridAction([$this, 'onDelete'], ['id' => '{id}']);

        // custom button presentation
        $action1->setUseButton(TRUE);
        $action2->setUseButton(TRUE);

        // add the actions to the datagrid
        $this->datagrid->addAction($action1, 'Edit', 'fa:edit blue');
        $this->datagrid->addAction($action2, 'Delete', 'far:trash-alt red');

        // creates the datagrid model
        $this->datagrid->createModel();

        $panel = new TPanelGroup(_t('Bootstrap Datagrid'));
        $panel->add($this->datagrid)->style = 'overflow-x:auto';
        $panel->addFooter('footer');

        $panel = new TPanelGroup('Listagem de Pessoas');

        // Crie a ação para abrir o formulário
        $action_novo = new TAction(['PessoaForm', 'onEdit']); // Chama o método onPessoa da nova classe
        $action_novo->setParameter('register_state', 'false'); // Opcional: indica que é um novo registro


        $panel->addHeaderActionLink('Pessoa', $action_novo, 'fa:plus green');

        $action_novo = new TAction(['CidadeForm', 'onEdit']); // Chama o método onCidade da nova classe
        $action_novo->setParameter('register_state', 'false'); // Opcional: indica que é um novo registro


        $panel->addHeaderActionLink('Cidade', $action_novo, 'fa:plus green');

        
        $action_novo = new TAction(['EstadoForm', 'onEdit']); // Chama o método onEstado da nova classe
        $action_novo->setParameter('register_state', 'false'); // Opcional: indica que é um novo registro

        $panel->addHeaderActionLink('Estado', $action_novo, 'fa:plus green');
        

        $panel->add($this->datagrid)->style = 'overflow-x:auto';
        $panel->addFooter('Registros carregados do banco sample');

        // wrap the page content using vertical box
        $vbox = new TVBox;
        $vbox->style = 'width: 100%';
        //$vbox->add(new TXMLBreadCrumb('menu.xml', __CLASS__));
        $vbox->add($panel);

        parent::add($vbox);
    }

    /**
     * Load the data into the datagrid
     */
    function onReload()
    {

        // Abre transação com o banco definido no Model
        TTransaction::open('sample');

        // Carrega os registros do banco (opcionalmente com filtros via TCriteria)
        $repository = new TRepository('Pessoa');
        $Pessoas = $repository->load(new TCriteria);

        $this->datagrid->clear();
        if ($Pessoas) {
            foreach ($Pessoas as $Pessoa) {
                // Adiciona cada objeto do banco como uma linha na grid
                $this->datagrid->addItem($Pessoa);
            }
        }

        TTransaction::close();
    }

    /**
     * Executed when the user clicks at the column title
     */
    public function onColumnAction($param)
    {
        // get the parameter and shows the message
        $key = $param['column'];
        new TMessage('info', "You clicked at the column <b>{$key}</b>");
    }

    /**
     * Executed when the user clicks at the view button
     */

   public function onPessoa($param)
{
    // Carrega a página PessoaForm e executa o método onEdit lá de dentro
    TApplication::loadPage('PessoaForm', 'onEdit', $param);
}

public function onCidade($param)
{
    // Carrega a página CidadeForm e executa o método onEdit lá de dentro
    TApplication::loadPage('CidadeForm', 'onEdit', $param);
}
    
    public function onEstado($param)
    {
        TApplication::loadPage('EstadoForm', 'onEdit', $param);
    }
    
    /**
     * Executed when the user clicks at the delete button
     * STATIC Method, does't reload the page when executed
     */
    public static function onDelete($param)
    {
        // get the parameter and shows the message
        TTransaction::open('sample');
        $id = $param['id'];


        $pessoa = new Pessoa($id); // Carrega a pessoa de ID tal
        $pessoa->delete();         // Deleta o registro correspondente

        TTransaction::close();

        TApplication::loadPage('PessoaList', 'onReload');
        new TMessage('info', "Registro excluído com sucesso!");

        //new TMessage('error', "The register <b>{$id}</b> may not be deleted");
    }

    /**
     * shows the page
     */
    function show()
    {
        $this->onReload();
        parent::show();
    }
}
