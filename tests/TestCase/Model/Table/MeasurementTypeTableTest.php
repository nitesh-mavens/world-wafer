<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\MeasurementTypeTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\MeasurementTypeTable Test Case
 */
class MeasurementTypeTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\MeasurementTypeTable
     */
    public $MeasurementType;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.measurement_type',
        'app.measurement_type_values'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('MeasurementType') ? [] : ['className' => MeasurementTypeTable::class];
        $this->MeasurementType = TableRegistry::get('MeasurementType', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->MeasurementType);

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
