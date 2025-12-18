<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\OrderTransportStatusTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\OrderTransportStatusTable Test Case
 */
class OrderTransportStatusTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\OrderTransportStatusTable
     */
    public $OrderTransportStatus;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.order_transport_status'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('OrderTransportStatus') ? [] : ['className' => OrderTransportStatusTable::class];
        $this->OrderTransportStatus = TableRegistry::get('OrderTransportStatus', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->OrderTransportStatus);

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
