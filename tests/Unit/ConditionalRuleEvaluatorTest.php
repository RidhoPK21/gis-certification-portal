<?php
namespace Tests\Unit;

use App\Services\ConditionalRuleEvaluator;
use PHPUnit\Framework\TestCase;

class ConditionalRuleEvaluatorTest extends TestCase
{
    public function test_nested_conditional_rules_are_evaluated(): void
    {
        $service=new ConditionalRuleEvaluator();
        $rules=['all'=>[['field'=>'applicant_type','operator'=>'equals','value'=>'importer'],['field'=>'include_supplier','operator'=>'truthy']]];
        $this->assertTrue($service->passes($rules,['applicant_type'=>'importer','include_supplier'=>'yes']));
        $this->assertFalse($service->passes($rules,['applicant_type'=>'local','include_supplier'=>'yes']));
    }
}
