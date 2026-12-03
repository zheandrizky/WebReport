<div class="container">
	<h3 align="center">Galeri Item</h3>
	<div class="row" style="margin-top: 50px; margin-bottom: 50px;">
		<?php
			// print_r($itemgaleri);
			$this->db->select('*');
			$this->db->from('item_galeri');
			// $this->db->join('item_galeri', 'item_galeri.id_galeri = galeri.id','left');
			$this->db->where('id_galeri', $itemgaleri);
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
					<img class="materialboxed" src="<?php echo base_url('uploads/galeri/'. $key->nama_file); ?>">
				</div>
			</div>
		</div>
		<?php endforeach ?>
		
	</div>
</div>