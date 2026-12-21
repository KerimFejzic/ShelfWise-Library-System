<?php
declare(strict_types=1);
use OpenApi\Attributes as OA;
#[OA\Info(version:'1.1.0',title:'ShelfWise API',description:'Milestone 4 authenticated REST API')]
#[OA\SecurityScheme(securityScheme:'bearerAuth',type:'http',scheme:'bearer',bearerFormat:'JWT')]

#[OA\Schema(schema:'ApiError',type:'object',required:['status','error'],properties:[new OA\Property(property:'status',type:'integer'),new OA\Property(property:'error',type:'string')])]
class ShelfWiseDocsSetup {}
