<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\TestServerEmailsTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\TestServerEmailsTable Test Case
 */
class TestServerEmailsTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\TestServerEmailsTable
     */
    public $TestServerEmails;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.test_server_emails'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('TestServerEmails') ? [] : ['className' => TestServerEmailsTable::class];
        $this->TestServerEmails = TableRegistry::get('TestServerEmails', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->TestServerEmails);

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
