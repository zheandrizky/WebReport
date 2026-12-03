<section class="content container-fluid">
		<div class="box">
			<div class="box-header with-border">
				<h3 class="box-title">Video <?php echo $video->nama_video; ?></h3>
				<div class="box-tools pull-right">
					<button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip"
					title="Collapse">
					<i class="fa fa-minus"></i></button>
				</div>
			</div>
			<div class="box-body">
				<div class="row">
				<?php 
					$this->db->select('*');
					$this->db->from('video');
					$this->db->join('item_video', 'item_video.id_video = video.id','left');
					$this->db->where('item_video.id_video', $video->id);
					$query = $this->db->get()->result();
					
				 ?>
				<?php foreach ($query as $key ): ?>
					<div class="col-md-3">
					<a href="#" class="">
						<video width="400" controls>
						  <source src="<?php echo base_url('uploads/video/'. $key->nama_file); ?>" type="video/mp4">
						</video>
					</a>
				</div>
				<?php endforeach ?> 
				</div>
			</div>
		</div>
	</section>
