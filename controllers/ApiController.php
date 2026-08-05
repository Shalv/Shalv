<?php
class ApiController { public function tickets(): void { require_login(); json_response(['data'=>(new Ticket())->all()]); } }
