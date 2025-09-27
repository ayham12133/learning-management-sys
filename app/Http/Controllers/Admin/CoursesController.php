<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CreateCourseRequest;
use App\Models\Course;
use App\Models\User;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CoursesController extends Controller
{
    public function index(Request $request){
        
        $instructors = User::where('role', User::ROLE_INSTRUCTOR)->get();
        $categories = Category::active()->ordered()->get();
        
        $query = Course::query();

        if($request->has('search') && $request->search){
            $search = $request->search;
            $query->where(function($q) use ($search){
                $q->where('name','like',"%{$search}%")
                ->orWhere('description','like',"%{$search}%")
                ->orWhereHas('instructor', function($instructorQuery) use ($search) {
                    $instructorQuery->where('firstName', 'like', "%{$search}%")
                                   ->orWhere('lastName', 'like', "%{$search}%");
                });
            });
        }

        if($request->has('status') && $request->status !== ''){
            $query->where('status',$request->status);
        }

        if($request->has('instructor') && $request->instructor){
            $query->where('instructor_id',$request->instructor);
        }

        if($request->has('category') && $request->category){
            $query->where('category_id',$request->category);
        }

        $courses = $query->with(['instructor', 'category'])->latest()->paginate(10)->withQueryString();

        if ($request->ajax()) {
            return response()->json([
                'courses' => $courses,
                'pagination' => $courses->links()->render() // render pagination links
            ]);
        }
        
        return view('admin.courses.index',compact('instructors','categories','courses'));
    }

    public function create(){
        $instructors = User::where('role', User::ROLE_INSTRUCTOR)->get();
        $categories = Category::active()->ordered()->get();
        return view('admin.courses.create',compact('instructors', 'categories'));
    }

    public function edit(Course $course){
        $instructors = User::where('role', User::ROLE_INSTRUCTOR)->get();
        $categories = Category::active()->ordered()->get();
        return view('admin.courses.edit', compact('course', 'instructors', 'categories'));
    }


    public function store(CreateCourseRequest $request){
        $imageName = null;
        
        if ($request->hasFile('image')) {
            
            $image = $request->file('image');
            $fileName = Str::uuid() . '.' . $image->getClientOriginalExtension();
            $imageName = 'courses_img/' . $fileName;
            
            Storage::disk('public')->putFileAs('courses_img', $image, $fileName);
        }
        
        $validated = [
            'name' => $request->name,
            'price' => $request->price,
            'instructor_id' => $request->instructor_id,
            'category_id' => $request->category_id,
            'description' => $request->description,
            'rating' => $request->rating,
            'number_of_users' => $request->number_of_users,
            'status' => $request->status,
        ];
        
        if ($imageName) {
            $validated['image'] = $imageName;
        }
        
        $course = Course::create($validated);
        return redirect()->route('courses.index')->with('success', 'Course created successfully');
    }

    public function update(CreateCourseRequest $request, Course $course){
        $updateData = [
            'name' => $request->name,
            'price' => $request->price,
            'instructor_id' => $request->instructor_id,
            'category_id' => $request->category_id,
            'description' => $request->description,
            'rating' => $request->rating,
            'number_of_users' => $request->number_of_users,
            'status' => $request->status,
        ];
        
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($course->image && Storage::disk('public')->exists($course->image)) {
                Storage::disk('public')->delete($course->image);
            }
            
            $image = $request->file('image');
            $fileName = Str::uuid() . '.' . $image->getClientOriginalExtension();
            $imageName = 'courses_img/' . $fileName;
            
            Storage::disk('public')->putFileAs('courses_img', $image, $fileName);
            $updateData['image'] = $imageName;
        }
        
        $course->update($updateData);
        return redirect()->route('courses.index')->with('success', 'Course updated successfully');
    }
}
