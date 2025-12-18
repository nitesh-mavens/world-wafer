<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\SynonymsTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\SynonymsTable Test Case
 */
class SynonymsTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\SynonymsTable
     */
    public $Synonyms;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.synonyms',
        'app.synonym_values'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('Synonyms') ? [] : ['className' => SynonymsTable::class];
        $this->Synonyms = TableRegistry::get('Synonyms', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->Synonyms);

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
