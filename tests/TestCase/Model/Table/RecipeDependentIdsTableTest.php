<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\RecipeDependentIdsTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\RecipeDependentIdsTable Test Case
 */
class RecipeDependentIdsTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\RecipeDependentIdsTable
     */
    public $RecipeDependentIds;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.recipe_dependent_ids',
        'app.recipes',
        'app.tools',
        'app.process_type',
        'app.process_parameters',
        'app.users',
        'app.user_roles',
        'app.process_parameter_values',
        'app.business_units',
        'app.departments',
        'app.recipe_parameter_values',
        'app.recipe_parameters',
        'app.dependents'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('RecipeDependentIds') ? [] : ['className' => RecipeDependentIdsTable::class];
        $this->RecipeDependentIds = TableRegistry::get('RecipeDependentIds', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->RecipeDependentIds);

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
