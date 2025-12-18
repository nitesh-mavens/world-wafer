<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\WaferTypesTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\WaferTypesTable Test Case
 */
class WaferTypesTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\WaferTypesTable
     */
    public $WaferTypes;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.wafer_types'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('WaferTypes') ? [] : ['className' => WaferTypesTable::class];
        $this->WaferTypes = TableRegistry::get('WaferTypes', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->WaferTypes);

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
