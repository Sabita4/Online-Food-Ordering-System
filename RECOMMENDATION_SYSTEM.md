# Food Recommendation System

This document describes the recommendation system implemented for the food ordering platform.

## Overview

The recommendation system analyzes user order history to provide personalized food recommendations. It uses multiple strategies to generate recommendations:

1. **Frequently Ordered Foods**: Based on what the user has ordered most often
2. **Category-Based Recommendations**: Based on the user's favorite food categories
3. **Similar User Recommendations**: Based on what similar users have ordered
4. **Popular Foods**: Fallback for new users or when no personalized data is available
5. **Trending Foods**: Recently popular foods

## Features

### For Users

-   **Personalized Recommendations**: See food recommendations based on your order history
-   **Trending Foods**: Discover what's popular right now
-   **Similar Foods**: Find foods similar to what you're currently viewing
-   **Category-Based Suggestions**: Get recommendations from your favorite categories

### For Admins

-   **Analytics Dashboard**: View recommendation statistics and insights
-   **User Behavior Analysis**: Understand ordering patterns
-   **Popular Foods Tracking**: Monitor which foods are most popular
-   **Category Preferences**: See which categories are most ordered

## API Endpoints

### User Endpoints (Requires Authentication)

```
GET /api/recommendations
GET /api/recommendations/trending
GET /api/recommendations/new-user
GET /api/recommendations/similar/{foodId}
```

### Admin Endpoints

```
GET /recommendation-analytics
GET /admin/recommendations/user/{userId}
GET /admin/recommendations/food/{foodId}
```

## How It Works

### Recommendation Algorithm

1. **User History Analysis**:

    - Analyzes user's order history
    - Identifies frequently ordered foods
    - Determines favorite categories

2. **Collaborative Filtering**:

    - Finds users with similar ordering patterns
    - Recommends foods ordered by similar users

3. **Content-Based Filtering**:

    - Recommends foods from the same category
    - Suggests foods with similar characteristics

4. **Popularity-Based Fallback**:
    - Shows popular foods for new users
    - Provides trending foods for variety

### Recommendation Strategies

#### For Users with Order History

1. **Frequently Ordered Foods**: Foods the user has ordered multiple times
2. **Category-Based**: New foods from the user's favorite categories
3. **Similar User**: Foods ordered by users with similar preferences
4. **Popular Foods**: Most ordered foods across all users

#### For New Users

1. **Popular Foods**: Most ordered foods in the system
2. **Trending Foods**: Recently popular foods
3. **Category Diversity**: Mix of foods from different categories

## Frontend Components

### Recommendations Component

-   Located at: `resources/views/components/recommendations.blade.php`
-   Features:
    -   Dynamic loading with Alpine.js
    -   Tab switching between personalized and trending
    -   Responsive grid layout
    -   Loading and error states

### Similar Foods Component

-   Located at: `resources/views/components/similar-foods.blade.php`
-   Features:
    -   Category-based similar foods
    -   Recommendation-based similar foods
    -   Interactive tab switching

## Backend Services

### RecommendationService

-   Located at: `app/Services/RecommendationService.php`
-   Methods:
    -   `getRecommendations(User $user, $limit)`: Main recommendation method
    -   `getTrendingFoods($limit)`: Get recently popular foods
    -   `getNewUserRecommendations($limit)`: Recommendations for new users

### API Controllers

-   `RecommendationController`: Handles API requests
-   `RecommendationAnalyticsController`: Admin analytics

## Database Enhancements

### User Model

-   Added `orders()` relationship
-   Links users to their order history

### Food Model

-   Added `getOrderCountAttribute()`: Virtual attribute for order count
-   Added `getSimilarFoods($limit)`: Get foods from same category
-   Added scopes: `popular()`, `trending()`

## Usage Examples

### Getting User Recommendations

```php
$recommendationService = new RecommendationService();
$recommendations = $recommendationService->getRecommendations($user, 10);
```

### Getting Trending Foods

```php
$trendingFoods = $recommendationService->getTrendingFoods(10);
```

### Getting Similar Foods

```php
$similarFoods = $food->getSimilarFoods(5);
```

## Admin Analytics

The admin dashboard provides:

-   **User Statistics**: Total users, orders, average orders per user
-   **Popular Foods**: Most ordered foods with order counts
-   **Trending Foods**: Recently popular foods
-   **Category Preferences**: Most popular food categories
-   **Top Users**: Users with highest order counts
-   **Individual User Insights**: Detailed recommendations for specific users

## Future Enhancements

1. **Machine Learning Integration**: Implement more sophisticated algorithms
2. **Real-time Updates**: Update recommendations based on recent orders
3. **A/B Testing**: Test different recommendation strategies
4. **Performance Optimization**: Cache recommendations for better performance
5. **User Feedback**: Allow users to rate recommendations
6. **Seasonal Recommendations**: Consider time-based factors

## Technical Notes

-   Uses Laravel's Eloquent ORM for database queries
-   Implements Alpine.js for frontend interactivity
-   Follows Laravel best practices for service layer architecture
-   Includes proper error handling and loading states
-   Responsive design with Tailwind CSS

## Installation

The recommendation system is already integrated into the existing Laravel application. No additional installation steps are required.

## Testing

To test the recommendation system:

1. Create some test orders for different users
2. Visit the home page to see recommendations
3. View individual food pages to see similar foods
4. Access admin analytics at `/recommendation-analytics`

## Troubleshooting

### Common Issues

1. **No Recommendations Showing**: Ensure users have order history
2. **API Errors**: Check authentication and CSRF tokens
3. **Performance Issues**: Consider adding database indexes
4. **Empty Analytics**: Ensure there are orders in the database

### Debug Tips

-   Check browser console for JavaScript errors
-   Verify API endpoints are accessible
-   Ensure proper authentication for protected routes
-   Check database for order data
