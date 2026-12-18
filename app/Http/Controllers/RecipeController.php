<?php
namespace App\Http\Controllers;
use App\Models\Recipe;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
class RecipeController extends Controller
{
    public function index(Request $request) {
        $query = Recipe::visibleTo($request->user())->with(['category','user']);
        if ($request->filled('q')) $query->where('title','ilike','%'.str_replace(['%','_'],['\%','\_'],$request->q).'%');
        if ($request->filled('category')) $query->whereHas('category', fn($q) => $q->where('slug',$request->category));
        $recipes = $query->orderByDesc('is_default')->latest()->paginate(9)->withQueryString();
        $categories = Category::orderBy('name')->get();
        return view('recipes.index', compact('recipes','categories'));
    }
    public function mine(Request $request) { $recipes = $request->user()->recipes()->with('category')->latest()->paginate(9); return view('recipes.mine', compact('recipes')); }
    public function show(Request $request, Recipe $recipe) { abort_unless($recipe->is_default || $recipe->user_id === $request->user()->id, 404); $recipe->load(['category','user']); return view('recipes.show', compact('recipe')); }
    public function create() { $categories = Category::orderBy('name')->get(); return view('recipes.form', ['recipe'=>new Recipe(), 'categories'=>$categories, 'editing'=>false]); }
    public function store(Request $request) { $data = $this->validated($request); $data['user_id']=$request->user()->id; $data['is_default']=false; $data['slug']=$this->uniqueSlug($data['title']); $recipe=Recipe::create($data); return redirect()->route('recipes.show',$recipe)->with('success','Resep berhasil ditambahkan!'); }
    public function edit(Request $request, Recipe $recipe) { $this->authorize('update',$recipe); $categories=Category::orderBy('name')->get(); return view('recipes.form',compact('recipe','categories')+['editing'=>true]); }
    public function update(Request $request, Recipe $recipe) { $this->authorize('update',$recipe); $data=$this->validated($request); $data['slug']=$this->uniqueSlug($data['title'],$recipe->id); $recipe->update($data); return redirect()->route('recipes.show',$recipe)->with('success','Resep berhasil diperbarui.'); }
    public function destroy(Request $request, Recipe $recipe) { $this->authorize('delete',$recipe); $recipe->delete(); return redirect()->route('recipes.mine')->with('success','Resep berhasil dihapus.'); }
    private function validated(Request $request): array {
        return $request->validate([
            'title'=>['required','string','max:150'], 'category_id'=>['required','integer','exists:categories,id'],
            'description'=>['required','string','max:700'], 'cooking_time'=>['required','integer','min:1','max:1440'],
            'ingredients'=>['required','array','min:1','max:30'], 'ingredients.*'=>['required','string','max:180'],
            'instructions'=>['required','array','min:1','max:25'], 'instructions.*'=>['required','string','max:1000']
        ]);
    }
    private function uniqueSlug(string $title, ?int $ignoreId=null): string { $base=Str::slug($title) ?: 'resep'; $slug=$base; $n=2; while (Recipe::where('slug',$slug)->when($ignoreId,fn($q)=>$q->where('id','!=',$ignoreId))->exists()) $slug=$base.'-'.$n++; return $slug; }
}
