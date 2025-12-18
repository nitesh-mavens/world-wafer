<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\ProcessParametersTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\ProcessParametersTable Test Case
 */
class ProcessParametersTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\ProcessParametersTable
     */
    public $ProcessParameters;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.process_parameters',
        'app.process_types',
        'app.process_parameter_values'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('ProcessParameters') ? [] : ['className' => ProcessParametersTable::class];
        $this->ProcessParameters = TableRegistry::get('ProcessParameters', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->ProcessParameters);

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

    /**
     * Test buildRules method
     *
     * @return void
     */
    public function testBuildRules()
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
