@extends('layouts.adminIndex')

@section('content')
 
<section class="bg-center bg-no-repeat bg-[url('https://flowbite.s3.amazonaws.com/docs/jumbotron/conference.jpg')] bg-gray-700 bg-blend-multiply">
    <div class="px-4 mx-auto max-w-screen-xl text-center py-24 lg:py-56">
        <h1 class="mb-4 text-4xl font-extrabold tracking-tight leading-none text-white md:text-5xl lg:text-6xl">We invest in the world’s potential</h1>
        <p class="mb-8 text-lg font-normal text-gray-300 lg:text-xl sm:px-16 lg:px-48">Here at Flowbite we focus on markets where technology, innovation, and capital can unlock long-term value and drive economic growth.</p>
        <div class="flex flex-col space-y-4 sm:flex-row sm:justify-center sm:space-y-0">
            <a href="{{route('admin.create')}}" class="inline-flex justify-center items-center py-3 px-5 text-base font-medium text-center text-white rounded-lg bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-900">
                Create blog
                <svg class="w-3.5 h-3.5 ms-2 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h12m0 0L9 1m4 4L9 9"/>
                </svg>
            </a> 
        </div>
    </div>
</section>

<div class="relative overflow-x-auto shadow-md sm:rounded-lg">
    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
            <tr>
                <th scope="col" class="px-6 py-3">
                    Blog Title
                </th>
                <th scope="col" class="px-6 py-3">
                    Author
                </th>
                <th scope="col" class="px-6 py-3">
                    Short Description
                </th>
                <th scope="col" class="px-6 py-3">
                    Content
                </th>
                <th scope="col" class="px-6 py-3">
                    Image
                </th>
                <th scope="col" class="px-6 py-3 text-center">
                    Action
                </th>
            </tr>
        </thead>
        <tbody>
            @if (count($Posts))
             @foreach ($Posts as $post)
              <tr class="bg-white dark:bg-gray-800">
                <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                    {{$post->blog_title}}
                </th>
                <td class="px-6 py-4">
                    {{$post->author}}
                </td>
                <td class="px-6 py-4">
                    {{$post->short_description}}
                </td>
                <td class="px-6 py-4">
                    {{$post->content}}
                </td>
                <td class="px-6 py-4">
                    {{$post->images}}
                </td>
                <td class="px-6 py-4">
                    <a href="{{route('admin.edit',$post->id)}}" class="font-medium text-blue-600 dark:text-blue-500 hover:underline">
                     Edit
                    </a>
                    <form action="#" method="post">
                     <button class="font-medium text-blue-600 dark:text-blue-500 hover:underline" type="submit">Delete</button>
                    </form>
                </td>
            </tr>
             @endforeach
            @else
            <p>No Data</p>
            @endif
        </tbody>
    </table>
</div>


  @if (count($Posts))
   <nav class="m-auto w-fit p-5">
    {{$Posts->links()}}
   </nav>
  @endif


@endsection