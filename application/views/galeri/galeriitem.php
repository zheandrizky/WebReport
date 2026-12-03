<section class="content container-fluid">
		<div class="box">
			<div class="box-header with-border">
				<h3 class="box-title">Galeri <?php echo $galeri->nama_galeri; ?></h3>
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
					$this->db->from('galeri');
					$this->db->join('item_galeri', 'item_galeri.id_galeri = galeri.id','left');
					$this->db->where('item_galeri.id_galeri', $galeri->id);
					$query = $this->db->get()->result();
					//print_r($query);
				 ?>
				<?php foreach ($query as $key ): ?>
					<div class="col-md-3">
					<a href="#" class="">
						<img class="img-thumbnail" src="<?php echo base_url('uploads/galeri/'. $key->nama_file); ?>" alt="">
						<!-- <div class="caption">
				          <p><?php echo $key->nama_file; ?></p>
				        </div> -->
					</a>
				</div>
				<?php endforeach ?> 
				</div>
			</div>
		</div>
	</section>
