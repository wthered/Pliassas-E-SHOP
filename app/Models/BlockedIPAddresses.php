<?php

	namespace App\Models;

	use Illuminate\Database\Eloquent\Model;

	class BlockedIPAddresses extends Model {
		// Optional, but good to be explicit
		public $timestamps = true;

		// Allow these fields to be mass-assigned
		protected $table = 'blocked_ips';

		// Make sure timestamps are used
		protected $fillable = [
			'ip_address',
			'notes'
		];
	}
