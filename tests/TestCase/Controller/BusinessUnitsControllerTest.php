<?php
namespace App\Test\TestCase\Controller;

use App\Controller\BusinessUnitsController;
use Cake\TestSuite\IntegrationTestCase;

/**
 * App\Controller\BusinessUnitsController Test Case
 */
class BusinessUnitsControllerTest extends IntegrationTestCase
{

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.business_units',
        'app.departments',
        'app.users',
        'app.user_roles',
        'app.messages',
        'app.orders',
        'app.order_details',
        'app.order_lot_details',
        'app.recipes',
        'app.tools',
        'app.process_type',
        'app.process_parameters',
        'app.process_parameter_values',
        'app.tools_area',
        'app.recipe_parameter_values',
        'app.recipe_parameters',
        'app.tools_left',
        'app.recipes_left',
        'app.wafer_details',
        'app.users_left',
        'app.wafer_types',
        'app.wafer_types_left',
        'app.order_status_documents'
    ];

    /**
     * Test index method
     *
     * @return void
     */
    public function testIndex()
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test view method
     *
     * @return void
     */
    public function testView()
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test add method
     *
     * @return void
     */
    public function testAdd()
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test edit method
     *
     * @return void
     */
    public function testEdit()
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test delete method
     *
     * @return void
     */
    public function testDelete()
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
