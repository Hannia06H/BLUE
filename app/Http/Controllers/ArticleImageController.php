<<?php



use App\Models\ArticleImage;
use Illuminate\Http\Request;

class ArticleImageController extends Controller
{
    public function destroy($id)
    {
        $image = ArticleImage::findOrFail($id);

        // Eliminar archivo del storage
        $path = str_replace(asset('storage/') . '/', '', $image->url);
        \Storage::disk('public')->delete($path);

        // Eliminar registro
        $image->delete();

        return response()->json(['message' => 'Imagen eliminada correctamente']);
    }
}
