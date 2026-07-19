Assessment 1 – Basic Blog Application

GitHub repository: https://github.com/mattpullin/laravel-blog-assessment1/commits/main/

Approach

I used the provided Laravel project template and set up version control with Git and GitHub. This let me push regular commits to GitHub as I progressed through the assignment. I then created the MySQL database naming it laravel_blog using phpMyAdmin. I then configured the .env file with the correct database connection details so Laravel could talk to mysql instead of the default sqlite.I generated the post model and a migration for the posts table with the fields required. I added the fillable properties and ran the migration to create the table.Then, i generated a post factory to produce fake post data and then a seeder to insert teh records. Running the seeder then populated the posts table with the 10 sample posts for testing. I then defined the routes in web.php in line with the assignment to create, edit, save and delete posts. I set up a single post/save route handles both the creation and edit of posts by using updateOrCreate. I generated a postcontroller to implement the operations.I set up validation so the save method so field input is checked for a 50 character maximum, has content within them and the isactive has a selection and a flash messages to confirm each successful action to the user.Using the master layout app.blade.php from the template i then extended the other views required for the application. The _form.blade.php is used by both the create and edit pages to avoid duplicating the form. The listing page displays all posts in a table with edit and delete links for each post, and deleting asks for confirmation before proceeding.

Testing

I manually tested the full cycle of creating, viewing, updating, and deleting posts as well as the validation rules by submitting invalid data. I also wrote automated feature tests to confirm the functionality works.

Challenges

Laravel kept connecting to SQLite instead of mysql. The DB lines in my .env file were still commented out and the database name pointed at the wrong database, so my changes weren't taking effect. I fixed the .env values, cleared the config cache, and used php artisan tinker to confirm Laravel was actually connected to mysql.

I had two PHP installations caused which caused some configuration issues. I had both XAMPP's PHP and a standalone PHP 8.4 install on my machine which meant I was sometimes editing the wrong php.ini file. I had to enable the mysqli extension for phpmyadmin and the intl extension for the Laravel app in two different php.ini files before everything worked.

My views extended to the app.blade.php ok but the pages rendered with the layout only and none of the content because the names in my child views didn't match the names in the master layout. Once I aligned the names and checked each views code aligned the content displayed correctly.

Because I used a single save route for both create and edit, I wanted to understand how the same function handled both cases. I added dd($request->all()) to the save method in the post controller to inspect what the forms were submitting, then updated an existing post. The resulting dump showed the hidden id field arriving for record 11

array:5 [▼ // app\Http\Controllers\PostController.php:35
  "_token" => "75Ujfk0Y9QL7t643nk5jZwI3XIO7ik3fYt9dF8PG"
  "id" => "11"
  "title" => "This is a test post"
  "content" => "update and test"
  "is_active" => "No"
]

I then submitted the create form and confirmed the id arrives as null for a new post

array:5 [▼ // app\Http\Controllers\PostController.php:35
  "_token" => "75Ujfk0Y9QL7t643nk5jZwI3XIO7ik3fYt9dF8PG"
  "id" => null
  "title" => "test"
  "content" => "new"
  "is_active" => "Yes"

This showed me how the function works when the create form submits, the id is null, so updateOrCreate finds no matching post and inserts a new record. When the edit form submits, the hidden input passes the post's id through, so it finds that post and updates it instead.
