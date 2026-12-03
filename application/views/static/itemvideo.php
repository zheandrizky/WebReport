<div class="container">
	<h3 align="center">Video Item</h3>
	<div class="row" style="margin-top: 50px; margin-bottom: 50px;">
		<?php
			// print_r($itemgaleri);
			$this->db->select('*');
			$this->db->from('item_video');
			// $this->db->join('item_galeri', 'item_galeri.id_galeri = galeri.id','left');
			$this->db->where('id_video', $itemvideo);
			$query = $this->db->get();
			$fetch= $query->result();
			$jml = $query->num_rows();
			// print_r($jml);
			// print_r($query);
			// print_r($query);
		?>
		<?php foreach ($fetch as $key ): ?>
		<div class="col s12 m4">
			<div class="card">
				<div class="card-image">
					<video width="400" controls>
						  <source src="<?php echo base_url('uploads/video/'. $key->nama_file); ?>" type="video/mp4">
					</video>
				</div>
			</div>
		</div>
		<?php endforeach ?>
		
	</div>
</div>