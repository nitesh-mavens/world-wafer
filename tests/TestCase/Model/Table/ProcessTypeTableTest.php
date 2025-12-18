<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\ProcessTypeTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\ProcessTypeTable Test Case
 */
class ProcessTypeTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\ProcessTypeTable
     */
    public $ProcessType;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.process_type',
        'app.process_parameters'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('ProcessType') ? [] : ['className' => ProcessTypeTable::class];
        $this->ProcessType = TableRegistry::get('ProcessType', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->ProcessType);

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
