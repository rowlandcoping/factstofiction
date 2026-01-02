<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<?php set_include_path( get_include_path() . PATH_SEPARATOR . $_SERVER['DOCUMENT_ROOT'] ); ?>

<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">



<head>

	<meta http-equiv="Content-Type" content="text/html;charset=utf-8" />

		<title>Facts to the Fiction - Online</title>

<link rel="stylesheet" type="text/css" href="/styles/universal.css" />
<link rel="stylesheet" type="text/css" href="/styles/list.css" />
<link rel="stylesheet" type="text/css" href="/styles/online.css" />


<style type="text/css">



</style>

</head>




<body>


<div class="container">

	<div class="main">
			<div class="linevertthick">
			</div>
			<div class="header">
				<div class="logo">
				<a href="/index.php"><img src="/images/logosmall.png" alt="logo" /></a>
				</div>
				<div class="linethick">
				</div>
				<div class="menubar">
				<ul id="menusmall">

				<li id="profile"><a href="/profile/profile.php"></a></li>
				<li id="novels"><a href="/novels/novels.php"></a></li>
				<li id="stories"><a href="/stories/stories.php"></a></li>
				<li id="online"><a href="/online/online.php"></a></li>
				<li id="articles"><a href="/articles/articles.php"></a></li>
				<li id="links"><a href="/links/links.php"></a></li>
				</ul>

				</div>
				<div class="linethin">
				</div>
			
				<div class="sections">

				<ul id="articsec">

			<li id="blogs"><a href="/online/blogs/blogs.php">Blogs</a></li>
				<li id="line1"><img src="/images/secline.png" /></li>
				<li id="websites"><a href="/online/websites/websites.php">Websites</a></li>
				
				</ul>
				</div>
			
				<div class="linethin">
				</div>
			</div>

			<div class="segment"> 
				
			<ul id="max">
			<li id="maxli"><a href="http://maxplenty.blogspot.co.uk/search?updated-min=2009-01-01T00:00:00-08:00&updated-max=2010-01-01T00:00:00-08:00&max-results=6" target="blank" ><img src="/links/images/moneyfire.png" /></a></li>
			<li class="line2"><img src="/images/secline.png" /></li>
			<li class="title" id="maxtitle"><a href="http://maxplenty.blogspot.co.uk/search?updated-min=2009-01-01T00:00:00-08:00&updated-max=2010-01-01T00:00:00-08:00&max-results=6" target="blank" >Money for Nothing</a></li>
			<li class="line3"><img src="/images/secline.png" /></li>
			<li class="text" id="maxtext">Read the continuing adventures of Max Plenty as he embarks on an attempt to escape a from the salesperson cycle and pursue an alternative career in... well, anything really.</li>
			</ul>

		<div class="linethin2"></div>	
				
				
			<ul id="roadtrip">
			<li id="roadtripli"><a href="http://rovingrowland.blogspot.co.uk/2008/07/departure-and-arrival.html" target="blank" ><img src="/links/images/longroad.png" /></a></li>
			<li class="line2"><img src="/images/secline.png" /></li>
			<li class="title" id="roadtriptitle"><a href="http://rovingrowland.blogspot.co.uk/2008/07/departure-and-arrival.html" target="blank" >Rowland's <br />Trans-Continental <br />Adventure</a></li>
			<li class="line3"><img src="/images/secline.png" /></li>
			<li class="text" id="roadtriptext">This is my own personal real life blog of my journey through the heart of America, and my attempts to get to the bottom of a culture we see so much of yet understand so little.</li>
			</ul>
			
			
			<div class="linethin2">
				</div>
			


			
			<ul id="cookery">
			<li id="cookeryli"><a href="http://www.cookery-corner.co.uk/" target="blank" ><img src="/links/images/cookery.png" /></a></li>
			<li class="line2"><img src="/images/secline.png" /></li>
			<li class="title" id="cookerytitle"><a href="http://www.cookery-corner.co.uk/" target="blank" >Cookery Corner</a></li>
			<li class="line3"><img src="/images/secline.png" /></li>
			<li class="text" id="cookerytext">If you only visit one cookery site on the internet, you'd probably be better off looking elsewhere.  If, however you want to combine thrown together recipes with ground breaking review-based journalism, all hand-coded in the style of an early 90's GCSE project, then look no further.</li>
			</ul>
			
			
			
		</div>

			<div class="bottom">
	
				<div class="linethin">
			</div>
			<div class="sections">
				<ul id="articsec">

			<li id="blogs"><a href="/online/blogs/blogs.php">Blogs</a></li>
				<li id="line1"><img src="/images/secline.png" /></li>
				<li id="websites"><a href="/online/websites/websites.php">Websites</a></li>
				
				</ul>
				</div>
<div class="linethin">
			</div>
				<div class="menubar">

				<ul id="menusmall">

				<li id="profile"><a href="/profile/profile.php"></a></li>
				<li id="novels"><a href="/novels/novels.php"></a></li>
				<li id="stories"><a href="/stories/stories.php"></a></li>
				<li id="online"><a href="/online/online.php"></a></li>
				<li id="articles"><a href="/articles/articles.php"></a></li>
				<li id="links"><a href="/links/links.php"></a></li>
				</ul>

				</div>
<div class="linethick">
			</div>
			</div>
		</div>

		
	
	
		
		<div class="right">
			
			<div class="showsec">
			
<div class="logosec">
		
				<img src="/images/online.png" />
		</div>	
			<div class="linethin">
			</div>
			
			<div class="text">
				
				<h1 class="showsec">
				Online
				</h1>
				</div>
				<div class="linethin">
			</div>
			</div>
			
			
			
			<div class="links">

			<?php
			
			$pieceno=0;
			include ('linkrel/linkremove.php');
			include ('linkrel/onlinelink.php');

			?>
			</div>

		</div>
	</div>
</div>
<?php
include ('analytics.php');
?>


</body>
</html>















