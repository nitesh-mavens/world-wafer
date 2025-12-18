<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\LanguageSettingsTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\LanguageSettingsTable Test Case
 */
class LanguageSettingsTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\LanguageSettingsTable
     */
    public $LanguageSettings;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.language_settings'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('LanguageSettings') ? [] : ['className' => LanguageSettingsTable::class];
        $this->LanguageSettings = TableRegistry::get('LanguageSettings', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->LanguageSettings);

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
