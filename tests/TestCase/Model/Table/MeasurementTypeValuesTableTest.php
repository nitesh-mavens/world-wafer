<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\MeasurementTypeValuesTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\MeasurementTypeValuesTable Test Case
 */
class MeasurementTypeValuesTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\MeasurementTypeValuesTable
     */
    public $MeasurementTypeValues;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.measurement_type_values',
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
        $config = TableRegistry::exists('MeasurementTypeValues') ? [] : ['className' => MeasurementTypeValuesTable::class];
        $this->MeasurementTypeValues = TableRegistry::get('MeasurementTypeValues', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->MeasurementTypeValues);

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
