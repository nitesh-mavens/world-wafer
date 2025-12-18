<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\NewsAnnouncementsTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\NewsAnnouncementsTable Test Case
 */
class NewsAnnouncementsTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\NewsAnnouncementsTable
     */
    public $NewsAnnouncements;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.news_announcements'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('NewsAnnouncements') ? [] : ['className' => NewsAnnouncementsTable::class];
        $this->NewsAnnouncements = TableRegistry::get('NewsAnnouncements', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->NewsAnnouncements);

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
