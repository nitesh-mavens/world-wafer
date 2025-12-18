<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\MonthlyReportManageTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\MonthlyReportManageTable Test Case
 */
class MonthlyReportManageTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\MonthlyReportManageTable
     */
    public $MonthlyReportManage;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.monthly_report_manage'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('MonthlyReportManage') ? [] : ['className' => MonthlyReportManageTable::class];
        $this->MonthlyReportManage = TableRegistry::get('MonthlyReportManage', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->MonthlyReportManage);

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
