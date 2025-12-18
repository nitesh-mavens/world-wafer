<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\WaferDetailsTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\WaferDetailsTable Test Case
 */
class WaferDetailsTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\WaferDetailsTable
     */
    public $WaferDetails;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.wafer_details',
        'app.order_lot_details',
        'app.orders',
        'app.order_details',
        'app.recipes',
        'app.tools',
        'app.process_type',
        'app.process_parameters',
        'app.process_parameter_values',
        'app.business_units',
        'app.recipe_parameter_values',
        'app.recipe_parameters',
        'app.lots',
        'app.wafers'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('WaferDetails') ? [] : ['className' => WaferDetailsTable::class];
        $this->WaferDetails = TableRegistry::get('WaferDetails', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->WaferDetails);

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
