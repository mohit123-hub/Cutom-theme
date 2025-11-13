<?php get_header(); ?>

<div class="hero-section">
    <div class="container">
        <h1>Welcome to My Blog</h1>
        <p>Fresh ideas, creative content, and amazing stories</p>
        <a href="#content" class="btn">Explore Posts</a>
    </div>
</div>

<div class="content-area" id="content">
    <div class="container">
        <div class="posts-grid">
            <?php
            if (have_posts()) :
                while (have_posts()) : the_post();
            ?>
                <article class="post-card">
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="post-thumbnail">
                            <?php the_post_thumbnail('medium'); ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="post-content">
                        <h2 class="post-title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h2>
                        <div class="post-excerpt">
                            <?php the_excerpt(); ?>
                        </div>
                        <a href="<?php the_permalink(); ?>" class="read-more">Read More →</a>
                    </div>
                </article>
            <?php
                endwhile;
            else :
            ?>
                <p>No posts found.</p>
            <?php endif; ?>
        </div>
    </div>
</div>