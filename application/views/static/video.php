<main style="margin-top: 50px; margin-bottom: 50px;">
	<div class="container">
		
		<h3 align="center">Video Kami</h3>
		<!-- <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Rem neque voluptatum labore, voluptate consequatur culpa. Dicta facere blanditiis, voluptas delectus id animi aspernatur beatae repudiandae corrupti maiores! Numquam, minus, hic.</p>
		<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Nemo inventore expedita repellendus optio, ducimus deserunt at facere blanditiis, ratione, doloremque perspiciatis dignissimos non! Ratione deserunt recusandae ex dignissimos quas, necessitatibus!</p>
		<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Pariatur saepe, fugiat animi distinctio laborum porro delectus, vero beatae dolorem mollitia quo suscipit ullam deserunt nulla a omnis tempora eveniet repellat!</p>
		<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Vel, eius commodi, dolorum suscipit dignissimos ea! Consectetur nihil, id eaque impedit mollitia fugiat tempore quo, nesciunt possimus tempora reiciendis architecto quod.</p> -->
		
		<div class="row">
			<?php foreach ($video as $key): ?>
			<div class="col s4">
				<div class="card">
					<div class="card-image waves-effect waves-block waves-light">
						<img class="activator" src="https://www.freeiconspng.com/uploads/no-image-icon-13.png">
					</div>
					<div class="card-content">
						<span class="card-title activator grey-text text-darken-4"><?php echo $key->nama_video; ?><i class="material-icons right">more_vert</i></span>
						<p><a href="<?php echo base_url('homepage/itemvideo/'. $key->id); ?>">Views</a></p>
					</div>
					<div class="card-reveal">
						<span class="card-title grey-text text-darken-4"><?php echo $key->nama_video; ?><i class="material-icons right">close</i></span>
						<p>Kumpulan Video Album <?php echo $key->nama_video; ?></p>
					</div>
				</div>
			</div>
			
			<?php endforeach ?>
		</div>
	</div>
</main>