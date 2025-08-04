<?php

namespace App\RMVC\Route;

class RouteDispatcher
{
    private array $paramMap = [];
    private array $paramRequestMap = [];
    private string $requestUri = "/";
    private RouteConfiguration $routeConfiguration;
    
    public function __construct(RouteConfiguration $routeConfiguration)
    {
        $this->routeConfiguration = $routeConfiguration;
    }

    public function process()
    {
        $this->saveRequestUri();

        $this->setParamMap();

        $this->makeRegexRequest();

        $this->run();
    }

    private function saveRequestUri()
    {
        if ($_SERVER['REQUEST_URI'] !== "/") {
            $this->requestUri = $this->clean($_SERVER['REQUEST_URI']);
            $this->routeConfiguration->route = $this->clean($this->routeConfiguration->route);
        }
    }

    private function clean($str):string
    {
        return preg_replace("/(^\/)|(\/$)/","", $str);
    }

    private function setParamMap()
    {
        $routeArray = explode("/", $this->routeConfiguration->route);

        foreach ($routeArray as $index => $param) {
            if(preg_match("/{.*}/", $param))
            {
                $this->paramMap[$index] = preg_replace("/(^{)|(}$)/", "", $param);
            }
        }
    }

    private function makeRegexRequest()
    {
        $requestUriArray = explode("/", $this->requestUri);

        foreach ($this->paramMap as $index => $param) {
            if(!isset($requestUriArray[$index])){
                return;
            }
            $this->paramRequestMap[$param] = $requestUriArray[$index];
            $requestUriArray[$index] = "{.*}";
        }

        $this->requestUri = implode("/", $requestUriArray);

        $this->requestUri = str_replace("/", "\/", $this->requestUri);
    }

    private function run()
    {
        if(preg_match("/$this->requestUri/", $this->routeConfiguration->route)){
            $this->render();
        }
    }

    private function render()
    {
        $className = $this->routeConfiguration->controller;

        $action = $this->routeConfiguration->action;

        print((new $className)->$action(...$this->paramRequestMap));

        die();
    }
}