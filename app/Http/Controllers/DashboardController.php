<?php
namespace App\Http\Controllers;
use App\Models\Recipe;
use App\Models\Category;
use Illuminate\Http\Request;
class DashboardController extends Controller
{
    public function __invoke(Request $request) {
        $user = $request->user();
        $recipes = Recipe::visibleTo($user)->with('category')->latest()->take(6)->get();
        $totalRecipes = Recipe::visibleTo($user)->count();
        $myRecipes = $user->recipes()->count();
        $categories = Category::withCount(['recipes' => fn($q) => $q->where(fn($x) => $x->where('is_default',true)->orWhere('user_id',$user->id))])->orderBy('name')->get();
        return view('dashboard', compact('recipes','totalRecipes','myRecipes','categories'));
    }
}
