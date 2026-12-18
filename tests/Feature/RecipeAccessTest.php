<?php
namespace Tests\Feature;
use App\Models\Category;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class RecipeAccessTest extends TestCase
{
    use RefreshDatabase;
    public function test_user_cannot_edit_another_users_recipe(): void {
        $owner=User::factory()->create(); $visitor=User::factory()->create();
        $category=Category::create(['name'=>'Makanan utama','slug'=>'makanan-utama']);
        $recipe=Recipe::create(['user_id'=>$owner->id,'category_id'=>$category->id,'title'=>'Resep privat','slug'=>'resep-privat','description'=>'Tes','ingredients'=>['Bahan'],'instructions'=>['Langkah'],'cooking_time'=>10,'is_default'=>false]);
        $this->actingAs($visitor)->get(route('recipes.edit',$recipe))->assertForbidden();
    }
}
