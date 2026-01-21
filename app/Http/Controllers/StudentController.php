<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{

    public function datepage()
    {
        return view('student.date-page');
    }

    public function studentdashboard()
    {
        $booking = Booking::where('user_id', Auth::id())->whereHas('book')->with('book')->get();
        return view('student.student-dashboard', compact('booking'));
    }

    public function searchbook(Request $request)
    {
        // dd($request->all());
        $item = $request->input('search');
        $availablebooks = Book::where('title', 'LIKE', '%' . $item . '%')->paginate(1);
        return view('student.all-book', compact('availablebooks'));
    }


    public function datestore(Request $request)
    {
        $request->validate([
            'issue_date' => 'required|date',
            'return_date' => 'required|date|after:issue_date'
        ]);

        $startDate = $request->issue_date;
        $endDate = $request->return_date;

        session(['start' => $startDate]);
        session(['end' => $endDate]);
        return redirect()->route('student.allbook');
        // return view('student.all-book');
        // redirect()->route('student.allbook'); //It was causing black screen issue
    }

    public function allbooks()
    {
        $startDate = session('start');
        $endDate = session('end');

        // $bookedbooks = Booking::where('issue_date', '<', $endDate)->where('return_date', '>',  $startDate)->pluck('book_id');

        // $availablebooks = Book::whereNotIn('id', $bookedbooks)->paginate(4);
        $availablebooks = Book::where('quantity_available', '>', 0)->paginate(4);

        return view('student.all-book', compact('availablebooks'));
    }


    public function booking($id)
    {
        $book = Book::findOrFail($id);
        $availablebook = Booking::where('user_id', Auth::id())->where('book_id', $id)
            ->where('status', 'issued')->exists();
        return view('student.booking', compact('book', 'availablebook'));
    }


    public function finalbooking($id)
    {
        $book = Book::find($id);
        $issuedate = session('start');
        $returndate = session('end');

        if ($book->quantity_available > 0) {
            $booking = new Booking();
            $booking->book_id = $id;
            $booking->user_id = Auth::id();
            $booking->issue_date = $issuedate;
            $booking->return_date = $returndate;
            $booking->status = "issued";
            $booking->save();

            $book->quantity_available = $book->quantity_available - 1; //Remain Books 
            $book->save();
        } else {
            return back()->with('msg', "Book is not available");
        }
        return redirect()->back();
        // ->route('student.finaldetail', ['id' => $id]);
    }

    public function deletebooking($id)
    {
        // dd($id);
        $booking = Booking::find($id);
        $booking->delete();

        $bookid = $booking->book_id;

        // $bookup = new Book();
        if ($bookid) {
            $book = Book::findOrFail($bookid);
            $book->quantity_available = $book->quantity_available + 1;
            $book->save();
        }

        return redirect()->route('student.dashboard')->with('msg', 'Issued book has been deleted');
    }
}
