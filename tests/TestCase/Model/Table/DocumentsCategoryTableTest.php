<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\DocumentsCategoryTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\DocumentsCategoryTable Test Case
 */
class DocumentsCategoryTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\DocumentsCategoryTable
     */
    public $DocumentsCategory;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.documents_category'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('DocumentsCategory') ? [] : ['className' => DocumentsCategoryTable::class];
        $this->DocumentsCategory = TableRegistry::get('DocumentsCategory', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->DocumentsCategory);

        parent::tearDown();
    }

    /**
     * Test initialize method
     *
     * @return void
     */
    public function testInitialize()
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test validationDefault method
     *
     * @return void
     */
    public function testValidationDefault()
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
