<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;
use Cake\ORM\TableRegistry;
/**
 * UploadFlow Model
 *
 * @property \App\Model\Table\OrdersTable&\Cake\ORM\Association\BelongsTo $Orders
 *
 * @method \App\Model\Entity\UploadFlow get($primaryKey, $options = [])
 * @method \App\Model\Entity\UploadFlow newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\UploadFlow[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\UploadFlow|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\UploadFlow saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\UploadFlow patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\UploadFlow[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\UploadFlow findOrCreate($search, callable $callback = null, $options = [])
 */
class UploadFlowTable extends Table
{
    /**
     * Initialize method
     *
     * @param array $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config)
    {
        parent::initialize($config);

        $this->setTable('upload_flow');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('Orders', [
            'foreignKey' => 'order_id',
        ]);
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator)
    {
        $validator
            ->integer('id')
            ->allowEmptyString('id', null, 'create');

        $validator
            ->scalar('flow_name')
            ->maxLength('flow_name', 200)
            ->allowEmptyString('flow_name');

        $validator
            ->integer('created_by')
            ->allowEmptyString('created_by');

        $validator
            ->dateTime('created_at')
            ->allowEmptyDateTime('created_at');

        return $validator;
    }

 	/**
	 * checkifExists flow name method
	 */
	public function checkifExists($flowname,$order_id) {
		try {
			$fetchData = TableRegistry::get('UploadFlow')->find()
            ->select(['id'])
            ->where([
                'flow_name' => $flowname,
                'status' => '1'
                ])
            ->hydrate(false)->first();  


			return $fetchData;
		} catch (\PDOException $e) {
			$message = $e->getMessage();
			return $message;
		} catch (\Exception $e) {
			$message = $e->getMessage();
			return $message;
		}
	}


 	/**
	 * checkifExists flow name method
	 */
	public function getSavedFlow($flowId) {
		try {
			$fetchData = TableRegistry::get('UploadFlow')->find()
            ->where([
                'id' => $flowId,
                'status' => '1'
                ])
            ->hydrate(false)->first();  


			return $fetchData;
		} catch (\PDOException $e) {
			$message = $e->getMessage();
			return $message;
		} catch (\Exception $e) {
			$message = $e->getMessage();
			return $message;
		}
	}

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules)
    {
        $rules->add($rules->existsIn(['order_id'], 'Orders'));

        return $rules;
    }
}
