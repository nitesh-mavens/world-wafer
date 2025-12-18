<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\RecipeParametersTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\RecipeParametersTable Test Case
 */
class RecipeParametersTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\RecipeParametersTable
     */
    public $RecipeParameters;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.recipe_parameters',
        'app.recipes',
        'app.tools',
        'app.process_type',
        'app.process_parameters',
        'app.process_parameter_values',
        'app.business_units',
        'app.recipe_depds',
        'app.recipe_parameter_values'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('RecipeParameters') ? [] : ['className' => RecipeParametersTable::class];
        $this->RecipeParameters = TableRegistry::get('RecipeParameters', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->RecipeParameters);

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
