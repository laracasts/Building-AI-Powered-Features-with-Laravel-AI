<?php

use App\Mcp\Servers\SupportDeskServer;
use Laravel\Mcp\Facades\Mcp;

Mcp::web('/mcp', SupportDeskServer::class);