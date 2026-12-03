<div class="row">
	<div class="col s12 m12 l12">
		<div class="card">
			<div class="card-header" style="padding: 20px; background-color: #EE6E73;">
				<span class="card-title white-text">Daftar Nilai</span>
				<!-- <a href="<?php echo base_url('users/add'); ?>" class="btn-floating right waves-effect waves-light red"><i class="material-icons">add</i></a> -->
			</div>
			<div class="card-content">
				<table id="listcontrolpanel" class="highlight display responsive-table" width="100%">
					<thead>
						<tr>
							<th>No</th>
							<th>Kode Token</th>
							<th>Username</th>
							<th>Nama Lengkap</th>
							<th>NIDN</th>
							<th>Jenis Test</th>
							<th>Waktu Test</th>
							<th>Nilai</th>
							<th>Keterangan</th>
							<th>Action</th>
						</tr>
					</thead>
					<tbody>	
						<?php $no=0; foreach ($nilai as $row): ?>
						<tr>
							<td><?php echo ++$no; ?></td>
							<td><?php echo $row->kode; ?></td>
							<td><?php echo $row->username; ?></td>
							<td><?php echo $row->nama_lengkap; ?></td>
							<td><?php echo $row->nidn; ?></td>
							<td><?php echo $row->typesoal; ?></td>
							<td><?php echo $row->starttime; ?></td>
							<td><?php echo $row->nilai ?></td>
							<td><?php echo $row->psikolog; ?></td>
							<td>
								<a href="<?php echo base_url('nilai/delete/' . $row->id); ?>" class="btn-floating  waves-effect waves-light tooltipped red"><i class="material-icons prefix">delete</i></a>
							</td>
						</tr>
						<?php endforeach ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>

