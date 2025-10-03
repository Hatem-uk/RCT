<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class OrderCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'data' => $this->collection->map(function ($order) {
                return [
                    'id' => $order->id,
                    'cost' => $order->cost,
                    'lat' => $order->lat,
                    'long' => $order->long,
                    'location' => $order->location,
                    'status' => $order->status,
                    'agreement' => $order->agreement,
                    'finalforms' => $order->finalforms,
                    'streatdetail' => $order->streatdetail,
                    'floorcount' => $order->floorcount,
                    'main_type' => $order->main_type,
                    'landcheckimage' => $order->landcheckimage,
                    'electronicimage' => $order->electronicimage,
                    'nationalidimage' => $order->nationalidimage,
                    'identity_number' => $order->identity_number,
                    'client_birth' => $order->client_birth,
                    'number' => $order->number,
                    'user_id' => $order->user_id,
                    'areaspace_id' => $order->areaspace_id,
                    'build_id' => $order->build_id,
                    'buildtype_id' => $order->buildtype_id,
                    'design_id' => $order->design_id,
                    'sketch_id' => $order->sketch_id,
                    'preferable_id' => $order->preferable_id,
                    'receipt_id' => $order->receipt_id,
                    'created_at' => $order->created_at,
                    'updated_at' => $order->updated_at,
                    'area' => $order->area,
                    'has_pool' => $order->has_pool,
                    'user_status' => $order->user_status,
                    'agreed_terms' => $order->agreed_terms,
                    'opportunity_id' => $order->opportunity_id,
                    'service_user_id' => $order->service_user_id,
                    'quantity' => $order->quantity,
                    'type' => $this->determineType($order), // Add "type"
                ];
            }),
           
             
        ];
    }

    /**
     * Determine the type of the order.
     */
    private function determineType($order)
    {
        if (is_null($order->number) && 
            is_null($order->sketch_id) && 
            is_null($order->service_user_id) && 
            is_null($order->opportunity_id)) {
            return 'design';
        }
         if (is_null($order->number) && 
            is_null($order->design_id) && 
            is_null($order->service_user_id) && 
            is_null($order->opportunity_id)) {
            return 'sketch';
        }
         if (is_null($order->number) && 
            is_null($order->design_id) && 
            is_null($order->sketch_id) && 
            is_null($order->opportunity_id)) {
            return 'service';
        }
 if (is_null($order->number) && 
            is_null($order->design_id) && 
            is_null($order->sketch_id) && 
            is_null($order->service_user_id)) {
            return 'opportunity';
        }

        return 'orders'; // Default type
    }
}
