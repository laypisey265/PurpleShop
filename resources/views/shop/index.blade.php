```php
@extends('layouts.app')

@section('title', 'Online Store')

@section('content')

<style>
    :root {
        --purple: #7c3aed;
        --purple-dark: #5b21b6;
        --purple-light: #f3e8ff;
        --purple-soft: #faf5ff;
    }

    .shop-container {
        max-width: 1500px;
        margin: auto;
    }

    /* HERO BANNER */
    .shop-hero {
        background: linear-gradient(
            115deg,
            #4c1d95,
            #7c3aed,
            #c084fc
        );
        border-radius: 25px;
        padding: 55px 45px;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .shop-hero h1 {
        font-size: clamp(30px, 4vw, 52px);
        font-weight: 800;
        line-height: 1.2;
    }

    .hero-icon {
        font-size: 150px;
        color: rgba(255,255,255,.25);
    }

    .hero-btn {
        background: white;
        color: var(--purple-dark);
        border-radius: 50px;
        padding: 12px 28px;
        font-weight: 700;
        text-decoration: none;
        display: inline-block;
        transition: .3s;
    }

    .hero-btn:hover {
        background: #f3e8ff;
        color: var(--purple-dark);
        transform: translateY(-3px);
    }

    /* CATEGORY */
    .category-btn {
        display: inline-block;
        padding: 10px 20px;
        border-radius: 50px;
        background: var(--purple-light);
        color: var(--purple-dark);
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: .3s;
    }

    .category-btn:hover,
    .category-btn.active {
        background: var(--purple);
        color: white;
    }

    /* SEARCH */
    .search-box {
        border: 1px solid #e9d5ff;
        border-radius: 50px;
        padding: 12px 20px;
        background: white;
    }

    .search-box:focus {
        border-color: var(--purple);
        box-shadow: 0 0 0 3px rgba(124,58,237,.1);
    }

    .filter-select {
        border-radius: 50px;
        border: 1px solid #e9d5ff;
        padding: 12px 18px;
    }

    /* PRODUCT CARD */
    .product-card {
        border: none;
        border-radius: 20px;
        overflow: hidden;
        background: white;
        height: 100%;
        box-shadow: 0 5px 25px rgba(70,40,110,.07);
        transition: all .3s ease;
    }

    .product-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 15px 35px rgba(124,58,237,.15);
    }

    .product-image-wrapper {
        height: 250px;
        background: #ffffff;
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
        overflow: hidden;
        padding: 12px;
    }

    .product-image {
        width: 100%;
        height: 100%;
        object-fit: contain;
        transition: transform .4s ease;
    }

    .product-card:hover .product-image {
        transform: scale(1.07);
    }

    .product-placeholder {
        width: 100%;
        height: 100%;
        background: var(--purple-soft);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #a78bfa;
        font-size: 60px;
        border-radius: 12px;
    }

    .category-label {
        position: absolute;
        top: 15px;
        left: 15px;
        background: var(--purple);
        color: white;
        padding: 6px 13px;
        font-size: 11px;
        border-radius: 30px;
        font-weight: 600;
    }

    .product-name {
        font-size: 16px;
        font-weight: 700;
        color: #24143d