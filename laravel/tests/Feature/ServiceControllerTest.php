<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array
     */
    private function data(): array
    {
        return ['name'=>'Заміна колодок','description'=>'Передні гальмівні колодки','price'=>'950.00','duration'=>60];
    }

    /**
     * @return int
     */
    private function add(): int
    {
        return $this->postJson('/api/services',$this->data())->assertCreated()->json('data.id');
    }

    /**
     * @return void
     */
    public function test_crud_cycle(): void
    {
        $id=$this->add();
        $this->getJson('/api/services')->assertOk()->assertJsonCount(1,'data');
        $this->getJson('/api/services/'.$id)->assertOk()->assertJsonPath('data.price','950.00');
        $data=$this->data();$data['price']='1100.50';$data['duration']=75;
        $this->putJson('/api/services/'.$id,$data)->assertOk();
        $this->getJson('/api/services/'.$id)->assertJsonPath('data.price','1100.50');
        $this->deleteJson('/api/services/'.$id)->assertNoContent();
        $this->getJson('/api/services/'.$id)->assertNotFound();
        $this->assertDatabaseMissing('services',['id'=>$id]);
    }

    /**
     * @return void
     */
    public function test_invalid_data_is_not_saved(): void
    {
        $this->postJson('/api/services',['name'=>'x','price'=>-10,'duration'=>0])
            ->assertUnprocessable()->assertJsonValidationErrors(['name','price','duration']);
        $this->assertDatabaseCount('services',0);
    }

    /**
     * @return void
     */
    public function test_patch_keeps_other_fields_and_put_requires_them(): void
    {
        $id=$this->add();
        $this->patchJson('/api/services/'.$id,['price'=>'1000.25'])->assertOk();
        $this->getJson('/api/services/'.$id)->assertJsonPath('data.name','Заміна колодок')->assertJsonPath('data.price','1000.25');
        $this->putJson('/api/services/'.$id,['price'=>'2.00'])->assertUnprocessable();
    }

    /**
     * @return void
     */
    public function test_bad_json_and_array_body(): void
    {
        $headers=['CONTENT_TYPE'=>'application/json','HTTP_ACCEPT'=>'application/json'];
        $this->call('POST','/api/services',[],[],[],$headers,'{bad')->assertStatus(400);
        $this->call('POST','/api/services',[],[],[],$headers,'[]')->assertStatus(400);
    }

    /**
     * @return void
     */
    public function test_missing_service(): void
    {
        $this->getJson('/api/services/999999')->assertNotFound();
        $this->putJson('/api/services/999999',$this->data())->assertNotFound();
        $this->patchJson('/api/services/999999',['price'=>'900.00'])->assertNotFound();
        $this->deleteJson('/api/services/999999')->assertNotFound();
    }

    /**
     * @return void
     */
    public function test_unknown_field_and_too_precise_price(): void
    {
        $data=$this->data();$data['prcie']='900.00';$data['price']='10.555';
        $this->postJson('/api/services',$data)->assertUnprocessable()->assertJsonValidationErrors(['prcie','price']);
    }
}
