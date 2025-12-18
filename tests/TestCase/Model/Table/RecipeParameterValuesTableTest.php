<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\RecipeParameterValuesTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\RecipeParameterValuesTable Test Case
 */
class RecipeParameterValuesTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\RecipeParameterValuesTable
     */
    public $RecipeParameterValues;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.recipe_parameter_values',
        'app.recipes',
        'app.tools',
        'app.process_type',
        'app.process_parameters',
        'app.process_parameter_values',
        'app.business_units',
        'app.recipe_depds',
        'app.recipe_parameters'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('RecipeParameterValues') ? [] : ['className' => RecipeParameterValuesTable::class];
        $this->RecipeParameterValues = TableRegistry::get('RecipeParameterValues', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->RecipeParameterValues);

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
