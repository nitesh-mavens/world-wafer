<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\SynonymValuesTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\SynonymValuesTable Test Case
 */
class SynonymValuesTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\SynonymValuesTable
     */
    public $SynonymValues;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.synonym_values',
        'app.synonyms',
        'app.parameters',
        'app.parameter_values'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('SynonymValues') ? [] : ['className' => SynonymValuesTable::class];
        $this->SynonymValues = TableRegistry::get('SynonymValues', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->SynonymValues);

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
