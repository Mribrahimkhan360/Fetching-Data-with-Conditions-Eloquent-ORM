use App\Models\Post; // Import your model

class PostController extends Controller
{
    public function index()
    {
        // Fetch all posts with a specific status
        $publishedPosts = Post::where('status', 'published')->get();

        // Fetch the first post with a specific title
        $specificPost = Post::where('title', 'My First Post')->first();

        // Fetch a single record by its primary key (ID)
        $post = Post::find($id); // If you have an ID from a route parameter

        // Pass the data to a view
        return view('posts.index', ['posts' => $publishedPosts]);
    }
}
