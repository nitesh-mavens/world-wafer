<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\MeasurementTypeHistoryTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\MeasurementTypeHistoryTable Test Case
 */
class MeasurementTypeHistoryTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\MeasurementTypeHistoryTable
     */
    public $MeasurementTypeHistory;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.measurement_type_history',
        'app.measurement_types'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('MeasurementTypeHistory') ? [] : ['className' => MeasurementTypeHistoryTable::class];
        $this->MeasurementTypeHistory = TableRegistry::get('MeasurementTypeHistory', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->MeasurementTypeHistory);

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
