<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.admindashboard');
    }

    public function fetchdetail()
    {
        // $booking = Booking::where('status', 'issued')->orderBy('id', 'desc')->with('user')->with('book')->get();
        $booking = Booking::where('status', 'issued')
            ->whereHas('book')
            ->whereHas('user')
            ->with('user')
            ->with('book')
            ->orderBy('id', 'desc')
            ->get();
        $book = Book::count();
        $totalbook = Book::sum('quantity_total');
        $availablebook = Book::sum('quantity_available');
        return response()->json([
            'booking' => $booking,
            'book' => $book,
            'totalbook' => $totalbook,
            'availablebook' => $availablebook
        ]);
    }

    public function deletebooking($id)
    {
        $booking = Booking::find($id);
        $booking->delete();

        $bookid = $booking->book_id;

        // $bookup = new Book();
        if ($bookid) {
            $book = Book::findOrFail($bookid);
            $book->quantity_available = $book->quantity_available + 1;
            $book->save();
        }

        return response()->json([
            'success' => 'Booking has been deleted'
        ], 200);
    }

    public function fetchrecords($id) //on edit admin dashboard
    {
        $bookings = Booking::where('id', $id)->with(['book', 'user'])->first();
        return response()->json([
            'bookings' => $bookings
        ]);
    }

    public function updaterecords(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'title' => 'required|string',
            'author' => 'required|string',
            'isbn' => 'required|numeric',
            'issue_date' => 'required|date',
            'return_date' => 'required|date|after:issue_date'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $booking = Booking::where('id', $id)->with(['user', 'book'])->first();
        $data = $validator->validated();

        $booking->user->name = $data['name'];
        $booking->user->save();


        $booking->book->title = $data['title'];
        $booking->book->author = $data['author'];
        $booking->book->isbn = $data['isbn'];
        $booking->book->save();

        $booking->issue_date = $data['issue_date'];
        $booking->return_date = $data['return_date'];
        $booking->save();


        return response()->json([
            'message' => 'Booking Updated Successfully'
        ], 200);
    }

    public function allregistereduser()
    {
        return view('admin.all-user');
    }

    public function fetchuser(Request $request)
    {
        // dd($request->all());
        $query = User::where('role', 2);

        if ($request->name) {
            $query->where('name', 'LIKE', '%' . $request->name . '%');
        }

        if ($request->address) {
            $query->where('address', 'LIKE', '%' . $request->address . '%');
        }

        $users = $query->paginate(2);

        return response()->json([
            'users' => $users
        ]);
    }

    public function edituser($id)
    {
        $user = User::where('id', $id)->first();

        if (!$user) {
            return response()->json([
                'errors' => 'User not found'
            ], 404);
        }

        return response()->json([
            'user' => $user
        ]);
    }

    function updateuser(Request $request, $id)
    {
        // dd($request);
        $validator = Validator::make(
            $request->all(),
            [
                'name' => 'required|string',
                'email' => 'required|email',
                'phone' => 'required|string|digits:10',
                'address' => 'required|string'
            ]
        );

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
            ], 422);
        }

        $user = User::find($id);
        $data = $validator->validated();
        $user->update($data);

        return response()->json([
            'message' => 'User Updated successfully'
        ], 200);
    }

    public function deleteuser($id)
    {
        $user = User::findOrFail($id);

        if (!$user) {
            return response([
                'errors' => 'user not found'
            ], 404);
        }

        $user->delete();

        return response()->json([
            'message' => "user deleted successfully"
        ]);
    }


    // public function namesearch(Request $request)
    // {
    //     $name = $request->input('namesearch');
    //     // dd($name);
    //     $user = User::where('name', 'LIKE', '%' . $name . '%')->get();
    //     return response()->json([
    //         'user' => $user
    //     ], 200);
    // }




    public function exportdata()
    {
        $table = Booking::with(['user', 'book'])->get();
        $filename = "Bookings.csv";
        $handle = fopen($filename, 'w+');
        fputcsv($handle, array('Booking ID', 'User Name', 'Author name', 'ISBN', 'Issue date', 'return date'));

        foreach ($table as $row) {
            fputcsv($handle, array(
                //Correct way 
                // 1->

                $row->id,
                $row->user?->name,
                $row->book?->author,
                $row->book?->isbn,
                $row->issue_date,
                $row->return_date,

                // 2->
                // $row['id'],
                // $row['user']['name'],
                // $row['book']['author'],
                // $row['book']['isbn'],
                // $row['issue_date'],
                // $row['return_date'],


                //Wrong way 
                // $row['id'],
                // $row['user->name'],   
                // $row['book->details'],
                // $row['book->author'],
                // $row['book->isbn'],
                // $row['issue_date'],
                // $row['return_date']
            ));
        }

        fclose($handle);

        $headers = array(
            'Content-Type' => 'text/csv',
        );

        return Response::download($filename, 'tweets.csv', $headers);
    }

    // public function exportdata()
    // {
    //     $headers = [
    //         'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
    //         'Content-type'        => 'text/csv',
    //         'Content-Disposition' => 'attachment; filename=galleries.csv',
    //         'Expires'             => '0',
    //         'Pragma'              => 'public'
    //     ];

    //     // Get the list of bookings with the necessary relationships
    //     $list = Booking::with(['user', 'book'])->get(); 

    //     // Prepare the CSV content
    //     $callback = function () use ($list) {
    //         $FH = fopen('php://output', 'w');

    //         // Add the header row (e.g. column names)
    //         fputcsv($FH, ['Booking ID', 'User Name', 'Author name', 'ISBN', 'Issue date', 'return date']); // Adjust to your actual column names

    //         // Loop through the bookings and output each row to the CSV
    //         foreach ($list as $row) {
    //             // Assuming you're interested in specific columns. Adjust as needed:
    //             fputcsv($FH, [
    //                 $row->id,            // Booking ID
    //                 $row->user->name,    // User Name
    //                 $row->book->details,
    //                 $row->book->author,
    //                 $row->book->isbn,
    //                 $row->issue_date,
    //                 $row->return_date,
    //             ]);
    //         }

    //         fclose($FH);
    //     };

    //     return response()->stream($callback, 200, $headers);
    // }


    public function addbook()
    {
        return view('admin.add-book');
    }

    public function indexbook()
    {
        return view('admin.index-book');
    }

    public function storebook(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'image' => 'required|image|mimes:jpg,png,gif,jpeg',
            'title' => 'required|string',
            'author' => 'required|string',
            'isbn' => 'required|integer',
            'quantity_total' => 'required|integer|min:0',
            'quantity_available' => 'required|integer|min:0'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->messages()

            ], 422);
        }

        $data = $validator->validated();

        $path = $request->file('image')->store('bookimages', 'public');
        $data['image'] = $path;
        Book::create($data);

        return response()->json([
            'message' => 'Book added successfully'
        ], 200);
    }

    public function fetchbook()
    {
        $books = Book::orderBy('id', 'desc')->paginate(4);
        // ->get();
        // paginate(4);
        return response([
            'books' => $books
        ]);
    }

    public function editbook($id)
    {
        $books = Book::find($id);
        return response([
            'book' => $books
        ]);
    }

    public function updatebook(Request $request, $id)
    {
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'image' => 'nullable|image|mimes:jpg,png,gif,jpeg',
            'title' => 'required|string',
            'author' => 'required|string',
            'isbn' => 'required|integer',
            'quantity_total' => 'required|integer|min:0',
            'quantity_available' => 'required|integer|min:0'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->messages()
            ], 422);
        }

        $data = $validator->validated();
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('bookimages', 'public');
            $data['image'] = $path;
        }

        $book = Book::find($id);

        $book->update($data);

        return response()->json([
            'message' => 'Book updated successfully'
        ], 200);
    }

    public function deletebook($id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'message' => 'Book not found'
            ], 404);
        }

        $book->delete();

        return response()->json([
            'message' => 'Book deleted suuccessfully'
        ], 200);
    }
}
