<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\HomeTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\HomeTable Test Case
 */
class HomeTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\HomeTable
     */
    public $Home;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.home'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('Home') ? [] : ['className' => HomeTable::class];
        $this->Home = TableRegistry::get('Home', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->Home);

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
