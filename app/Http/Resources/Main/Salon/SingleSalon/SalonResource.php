<?php

namespace App\Http\Resources\Main\Salon\SingleSalon;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SalonResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        $five_star = $this->reviews->where('rating', 5)->count();
        $four_star = $this->reviews->where('rating', 4)->count();
        $tree_star = $this->reviews->where('rating', 3)->count();
        $two_star = $this->reviews->where('rating', 2)->count();
        $one_star = $this->reviews->where('rating', 1)->count();
        $total = $this->numberOfRatings();

        return [
            'id' => $this->id,
            'name' => $this->name,
            'city' => $this->city->name,
            'state' => $this->state->name,
            'image' => $this->getFirstMediaUrl('image') == "" ? asset('salon.png') :  $this->getFirstMediaUrl('image'),
            'video' => $this->getFirstMediaUrl('video'),
            'small_desc' => $this->small_desc,
            'desc' => $this->description,
            'ratings' => $this->averageRating(1) ?? 0,
            'reviews_count' => $this->numberOfReviews(),
            'rating_count' => $this->numberOfRatings(),
            'galleries' => $this->getMedia('galleries')->map(function ($media) {
                return [
                    'id' => $media->id,
                    'url' => $media->getUrl(),
                ];
            }),
            'services' => $this->services->map(function ($service) {
                return [
                    'id' => $service->id,
                    'slug' => $service->slug,
                    'name' => $service->name,
                    'duration' => $service->duration,
                    'image' => $service->getFirstMediaUrl('image'),
                    'price' => $service->price_usd
                ];
            }),
            'staffs' => $this->staffs->map(function ($staff) {
                return [
                    'id' => $staff->id,
                    'name' => $staff->name,
                    'job_title' => $staff->job_title,
                    'image' => $staff->getFirstMediaUrl('image'),
                    'social_media' => $staff->social_media
                ];
            }),
            'categories' => $this->categories->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                ];
            }),
            'reviews' => $this->reviews->map(function ($review) {
                return [
                    'id' => $review->id,
                    'rating' => $review->rating,
                    'review' => $review->review,
                    'date' => $review->created_at->diffForHumans(),
                    'user' => $review->author->name,
                    'image' => $review->author->getFirstMediaUrl('image'),
                ];
            }),
            'percentage' => [
                'five_star'  =>  round($total > 0
                    ? ($five_star / $total) * 100
                    : 0),
                'four_star'  =>  round($total > 0
                    ? ($four_star / $total) * 100
                    : 0),
                'tree_star'  =>  round($total > 0
                    ? ($tree_star / $total) * 100
                    : 0),
                'two_star'  =>  round($total > 0
                    ? ($two_star / $total) * 100
                    : 0),
                'one_star'  =>  round($total > 0
                    ? ($one_star / $total) * 100
                    : 0),
            ]
        ];
    }
}
