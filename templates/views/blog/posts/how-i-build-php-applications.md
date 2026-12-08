# How I Build PHP Applications
- April 21st, 2010 

I think that everyone who does web development for a living will agree that PHP is not the best language for building applications. The common complaints are:

- The global namespace is polluted with functions.
- Function names were apparently decided by a large cluster of monkeys flinging poop at keyboards.
- Absolutely no consistency in naming.
- Magic global variables.
- Configurable “sanitized input” magic.
- etc…

There is a lot to hate about PHP. There are too many articles [on how](https://web.archive.org/web/20100328164222/http://maurus.net/resources/programming-languages/php/) 
[PHP is](https://web.archive.org/web/20100421161938/http://webonastick.com/php.html) the “[worst language ever!](https://web.archive.org/web/20100612222305/http://shlomifish.org/open-source/anti/php/)”

I agree completely. PHP does suck. It’s not my favorite language to work with and if I had a choice, I would choose just about any other language over PHP.

### PHP Pays the Bills
I have a wife, and she likes it when we are able to buy food for our children. Unfortunately for me, PHP development has been very, very good to me. Writing code in PHP gives me a steady income that far exceeds the income I would make if I tried to make websites using Commodore64 BASIC. Being a capitalist, I realize that PHP, for all it’s flaws (I’m looking at you array() declaration syntax), is such a pervasive part of the core of the internet that it’s trivial for a good developer to get a great paying job working with PHP. PHP is installed on just about every server on the planet and a lot of really good companies use PHP simply because it’s so easy to get developers who know PHP. The other benefit to PHP is that it’s so simple and ridiculous that any programmer who doesn’t know PHP could master the basics in a day and be building pretty decent applications within a week or two. So, PHP certainly makes good financial sense all around.

But it’s still a miserable language to work with.

### Here’s Why
In just about every development job I’ve ever had, I’m generally the only developer on a project at any one time. I get assigned a task and am told “build this application by this date.” and sent off to do my thing. Over the years, I’ve developed a development process that I use to allow me to build applications of high complexity with little pain and suffering.

As a developer, I tend to shy away from large pre-built systems like Drupal and Joomla and I loathe large frameworks like CodeIgniter and the like. I like to build apps that keep my work close to the core, working with the native API and controlling my page output. I like SQL and prefer to write my queries myself rather than rely on behind-the-scenes magic that various ActiveRecord implementations provide.

In past projects I’ve worked on that used massive frameworks, I always seem to spend 90% of my time working the 10% of functionality that these frameworks do not natively provide. I’ve learned to trust my instincts and just write the code that I need for the application and ignore the promises of these frameworks to get me from point A to point B faster than doing it myself.

### The Promises of Frameworks
These frameworks all promise rapid development through pre-built methods and APIs that take me from Point A (the idea of the app I have to build) to Point B (the finished product). The problem I’ve found is that in the applications I need to build, Point B is never where I need to go. For example, let’s say that I’m building a Content Management System for work. The application flow looks something like this:

1. User views a page that has tabular data retrieved from the database.
2. User clicks on a record in that table to pull up a form to edit that data.
3. Application retrieves data from database, displays it in a form.
4. User edits the data, clicks Save.
5. Application takes the data from the request, checks the validity, then stores the data in the database.
6. [Repeat as needed]

Pretty simple workflow, and is often one of the things that these frameworks are built to handle. They’ll have ActiveRecord interfaces to automatically understand the data in the database. The framework will have a magic tabular output mechanism to take the list of records and make a large HTML table and display all of the data. The framework will also have some magic methods to create a form that is linked to the ActiveRecord entity and handle all the data validation and processing.

This all works great… as long as your application has a single table with a very strict set of rules. As soon as you add relationships between multiple tables and crazy business logic (which exists in every single application I’ve ever built), these frameworks start to fall apart. You then spend hours poring through documentation figuring out how to extend the ActiveRecord class with your own ActiveRecordSpecialTable class that handles the many-to-many relationships. Then you have to dive in to the output mechanisms and figure out how to trick the framework into displaying an edit form with data from multiple sources. And so on, and so forth. Forever.

Meanwhile, by merely applying your years of web development experience, you could have made two simple scripts. One to display tabular data and one to display a form. You could have quickly crafted a back end script to pull data from the database using an SQL statement like:

```sql
SELECT 
    posts.id,posts.title,posts.dtg,users.firstname,users.lastname 
FROM posts 
LEFT JOIN users 
    ON posts.user_id = users.id
WHERE posts.id = ?
```

Nice, simple, and easy to maintain.

The problem I noticed is that these frameworks are very good at taking my application from Point A to Point B, but very bad at taking my application from Point B to Point C.

Here’s What I Do
The first thing I do when I start a new project is build out my directory structure.

- **top_level_project_directory/**
  - htdocs/
    - js/
    - images/
    - css/
    - **index.php**
    -.htaccess
  - includes/
    - core/
    - model/
    - **{AppName}.php**
  - templates/
    - view/
     - header.tpl
     - footer.tpl
     - **base.tpl**

This directory structure assumes that I am building an application that exists on it’s own domain and I have control of server configuration to the point where I can place the includes and templates directories outside of the document root but still have them in the include_path of PHP. Sometimes when I don’t have this level of control on the server, I’ll just place those two files inside of htdocs/ and add rules to .htaccess to restrict direct access.

### htdocs/
The htdocs folder (or whatever you want to name your document root) is where I put all the files that are accessible to the outside world. I don’t put any scripts in there to perform any logic. It’s simply static files (with the exception of index.php).

#### index.php
This file is extremely lightweight. It handles every request that is not directed to a static file in htdocs/ and immediately sends control of the application logic to my “Controller”.

#### .htaccess
mod_rewrite is a beast, but I’ve developed a lightweight ruleset that I use on all my projects that traps every request, checks to see if that file exists, and if it doesn’t passes the request to index.php with the rest of the path sent as a request parameter.

```conf
RewriteEngine On
RewriteBase /
RewriteRule ^js/(.+)$ js/$1 [L]
RewriteRule ^css/(.+)$ css/$1 [L]
RewriteRule ^images/(.+)$ images/$1 [L]

RewriteCond %{SCRIPT_FILENAME} !-f
RewriteCond %{SCRIPT_FILENAME} !-d
RewriteRule ^(.+)$ index.php?path=$1&%{QUERY_STIRNG} [L]
```

### includes/
Inside the includes folder I always place all of my application logic. I always make a file that I name after the name of the application I am building that serves as my “Controller”. What it basically does is create a global object singleton that I use to put all of my application’s logical methods into. I also store data inside of this object for the templating process that occurs later.

#### core/
Inside the core directory I keep a few pre-built scripts that I’ve written that I lug around between projects. I will probably open source these sometime soon to go with this article, but it’s just about the most lightweight and basic “PHP framework” that has ever existed. Inside core/ you’ll find things like DB.php which is a generic class to provide database connectivity, and things like User.php, which I use to manage user accounts and session interactivity. These “core” parts of my framework have evolved quite organically over the last few years and are extremely lightweight. The DB.php script doesn’t provide a crazy new way to query a database, it really just provides AppName.php with a MySQLi database handle and pushes error data into my error stack instead of just die()ing like most people do when the database has an error.

#### model/
In this folder, I store all of the scripts that handle the hardcore logic for the application. Generally I have scripts in here broken down by which view they are needed for, but I decide what to put here on a case-by-case basis.

#### {AppName}.php
If I’m building a search engine, I’ll name this script “Search.php” and have the object it creates be called $Search. The name doesn’t really matter. I generally just use Common Sense. This script generally doesn’t do any heavy lifting for my application, but will look at the request (stored in the $_REQUEST['path'] variable) and decide what model script needs to handle the request.

### templates/
I store all of my output templates in the templates folder. I generally create a file called base.tpl that defines the overall output structure of my site. The HTML structure is defined in base.tpl along with all the script tags and CSS declarations. Inside the body tag, I generally will then have base.tpl load header.tpl at the top, footer.tpl at the bottom, and call the view template in between them. In some project’s I’ll use a CSS framework like YUI and have a pre-built page structure defined in base.tpl.

```html
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
	"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
	<head>
		<title><?php echo $AppName->title(); ?></title>
		<link rel="stylesheet" type="text/css" href="/css/reset-fonts-grids.css" />
		<link rel="stylesheet" type="text/css" href="/css/appname.css" />
		<?php
			if ( $AppName->view_css() ) {
		?> 
		<link rel="stylesheet" type="text/css" href="<?php echo $AppName->view_css(); ?>" />
		<?php
			}
		?> 
		<script type="text/javascript" src="/js/core/jquery.js"></script>
		<script type="text/javascript" src="/js/appname.js"></script>
		<?php
			if ( $AppName->view_js() ) {
		?> 
		<script type="text/javascript" src="<?php echo $AppName->view_js(); ?>"></script>
		<?php
			}
		?> 
		<link rel="shortcut icon" href="/favicon.ico" />
	</head>
	<body id="<?php echo $AppName->view(); ?>">
		<div id="doc3" class="yui-t2">
			<div id="hd" class="header">
				<?php include 'templates/header.tpl'; ?>
			</div>
			<div id="bd" class="content">
				<div id="yui-main" class="main">
					<div class="yui-b">
						<div class="yui-gc">
							<div id="primary" class="yui-u first primary">
								<?php include 'templates/primary/base.tpl'; ?>
							</div>
							<div id="secondary" class="yui-u secondary">
								<?php include 'templates/secondary/base.tpl'; ?>
							</div>
						</div>
					</div>	
				</div>
				<div id="sidebar" class="yui-b sidebar">
					<?php include 'templates/sidebar/base.tpl'; ?>
				</div>
			</div>
			<div id="ft" class="footer">
				<?php include 'templates/footer.tpl'; ?>
			</div>
		</div>
	</body>
</html>	
```

In that example, you can see that base.tpl defines the page structure using a 3-Column YUI grid layout. I have a primary content area, a secondary content area (the far right column) and a sidebar (far right column). In this example, I’ve created additional folders under templates/ called primary/, secondary/, and sidebar/. In those folders, I created a template file called base.tpl that looks at the view and checks to see if there is a template to display. If so, it will include that template in the output stream and if a file doesn’t exist, it will display a different template (generally a template that says “Uh-Oh, bad request…” or something along those lines).

## And That’s How I Do It
This structured approach that I use allows me to quickly build rich web applications. This approach works for me and I thought it would be useful to share. I don’t claim it’s the best solution for everyone (or anyone for that matter). This is just what I do.

Writing this article has made me decide that to open source my entire core framework, so I suppose my next article will be about that. I’ll add the link to the GitHub project as soon as I finish making my framework generic and cleaning it up for general distribution.
