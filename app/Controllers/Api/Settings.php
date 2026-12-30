<?php

namespace App\Controllers\Api;

use CodeIgniter\API\ResponseTrait;

class Settings extends Home {
	
use ResponseTrait;
	
public function getIndex() {
	return $this->respondNoContent();	
}

public function postSet() {
	try {
		$vartype = $this->request->getPost('type');
		$name = filterpost($this->request->getPost('name'));
		$value = filterpost($this->request->getPost('value'), $vartype);
		service('settings')->set($name, $value);

		$retval = [$name => $value];
		return $this->respond($retval);
	}
	catch(\throwable $ex) {
		return $this->fail($ex->getMessage());
	}
}

public function postDelete() {
	try {
		return $this->failNotFound();
		return $this->respond('ok');
	}
	catch(\throwable $ex) {
		return $this->fail($ex->getMessage());
	}
}

}
