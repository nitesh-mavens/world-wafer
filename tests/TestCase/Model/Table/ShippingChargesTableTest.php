<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\ShippingChargesTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\ShippingChargesTable Test Case
 */
class ShippingChargesTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\ShippingChargesTable
     */
    public $ShippingCharges;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.shipping_charges'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('ShippingCharges') ? [] : ['className' => ShippingChargesTable::class];
        $this->ShippingCharges = TableRegistry::get('ShippingCharges', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->ShippingCharges);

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
