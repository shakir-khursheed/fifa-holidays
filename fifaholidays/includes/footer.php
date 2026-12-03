<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <!-- About Column -->
            <div class="footer-col">
                <h3><?= clean(SITE_NAME) ?></h3>
                <p><?= clean(SITE_DESCRIPTION) ?></p>
                <div class="footer-social">
                    <a href="<?= SOCIAL_FACEBOOK ?>" target="_blank" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="<?= SOCIAL_INSTAGRAM ?>" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="<?= SOCIAL_YOUTUBE ?>" target="_blank" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    <a href="<?= SOCIAL_TWITTER ?>" target="_blank" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="footer-col">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="<?= BASE_URL ?>"><i class="fas fa-chevron-right"></i>Home</a></li>
                    <li><a href="<?= BASE_URL ?>?page=packages"><i class="fas fa-chevron-right"></i>Tour Packages</a></li>
                    <li><a href="<?= BASE_URL ?>?page=book-tour"><i class="fas fa-chevron-right"></i>Book a Tour</a></li>
                    <li><a href="<?= BASE_URL ?>?page=about"><i class="fas fa-chevron-right"></i>About Us</a></li>
                    <li><a href="<?= BASE_URL ?>?page=gallery"><i class="fas fa-chevron-right"></i>Photo Gallery</a></li>
                    <li><a href="<?= BASE_URL ?>?page=contact"><i class="fas fa-chevron-right"></i>Contact Us</a></li>
                </ul>
            </div>

            <!-- Popular Tours -->
            <div class="footer-col">
                <h3>Popular Tours</h3>
                <ul>
                    <?php
                    try {
                        $footerPkgs = db()->fetchAll("SELECT title, slug FROM packages WHERE is_active = 1 ORDER BY sort_order LIMIT 5");
                        foreach ($footerPkgs as $fp):
                    ?>
                    <li><a href="<?= BASE_URL ?>?page=package&slug=<?= $fp['slug'] ?>"><i class="fas fa-chevron-right"></i><?= clean($fp['title']) ?></a></li>
                    <?php endforeach; } catch (Exception $e) { } ?>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="footer-col">
                <h3>Contact Us</h3>
                <ul class="footer-contact">
                    <li><i class="fas fa-map-marker-alt"></i><span><?= clean(CONTACT_ADDRESS) ?></span></li>
                    <li><i class="fas fa-phone"></i><span><a href="tel:<?= CONTACT_PHONE ?>"><?= CONTACT_PHONE ?></a><br><a href="tel:<?= CONTACT_PHONE_2 ?>"><?= CONTACT_PHONE_2 ?></a></span></li>
                    <li><i class="fas fa-envelope"></i><span><a href="mailto:<?= CONTACT_EMAIL ?>"><?= CONTACT_EMAIL ?></a></span></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> <?= clean(SITE_NAME) ?>. All Rights Reserved.</p>
        </div>
    </div>
</footer>

<?php if (ENABLE_WHATSAPP_CHAT): ?>
<!-- WhatsApp Widget -->
<div class="whatsapp-widget">
    <a href="https://wa.me/<?= WHATSAPP_NUMBER ?>?text=Hello! I'm interested in your tour packages."
       target="_blank" class="whatsapp-btn" aria-label="Chat on WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>
</div>
<?php endif; ?>

<!-- Scroll to Top -->
<button class="scroll-top" id="scrollTop" aria-label="Scroll to top">
    <i class="fas fa-chevron-up"></i>
</button>

<!-- Lightbox -->
<div class="lightbox" id="lightbox">
    <span class="close-lb">&times;</span>
    <img src="" alt="Gallery image" id="lightboxImg">
</div>

<!-- JavaScript (optimized & minified logic) -->
<script>
// Mobile nav toggle
function toggleNav(){document.getElementById('navLinks').classList.toggle('active')}

// Scroll to top (passive listener, throttled)
!function(){
    var b=document.getElementById('scrollTop'),t=false;
    window.addEventListener('scroll',function(){
        if(!t){t=true;requestAnimationFrame(function(){b.classList.toggle('visible',window.scrollY>300);t=false})}
    },{passive:true});
    b.addEventListener('click',function(){window.scrollTo({top:0,behavior:'smooth'})});
}();

// Lightbox (event delegation — single listener on parent)
!function(){
    var lb=document.getElementById('lightbox'),img=document.getElementById('lightboxImg');
    var grid=document.querySelector('.gallery-grid');
    if(grid) grid.addEventListener('click',function(e){
        var item=e.target.closest('.gallery-item');
        if(!item)return;
        var src=item.querySelector('img');
        if(src){img.src=src.src;lb.classList.add('active')}
    });
    lb.addEventListener('click',function(){lb.classList.remove('active');img.src=''});
}();

// Close nav on link click (event delegation)
!function(){
    var nav=document.getElementById('navLinks');
    if(nav) nav.addEventListener('click',function(e){if(e.target.tagName==='A') nav.classList.remove('active')});
}();

// Scroll Reveal (IntersectionObserver, single instance)
!function(){
    var els=document.querySelectorAll('.reveal');
    if(!els.length)return;
    if(window.matchMedia('(prefers-reduced-motion:reduce)').matches){
        els.forEach(function(e){e.classList.add('revealed')});return;
    }
    var io=new IntersectionObserver(function(entries){
        for(var i=0;i<entries.length;i++){
            if(entries[i].isIntersecting){entries[i].target.classList.add('revealed');io.unobserve(entries[i].target)}
        }
    },{threshold:0.15,rootMargin:'0px 0px -40px 0px'});
    els.forEach(function(e){io.observe(e)});
}();

// Animated counters (optimized with single observer)
!function(){
    var cs=document.querySelectorAll('.stat-number[data-count]');
    if(!cs.length)return;
    function anim(el){
        var target=parseInt(el.getAttribute('data-count'),10),
            suffix=el.textContent.replace(/[0-9,]/g,'').trim(),
            dur=1600,start=performance.now();
        function tick(now){
            var p=Math.min((now-start)/dur,1),ease=1-Math.pow(1-p,3),
                v=Math.round(target*ease);
            el.textContent=v.toLocaleString()+suffix;
            if(p<1)requestAnimationFrame(tick);
        }
        requestAnimationFrame(tick);
    }
    var sio=new IntersectionObserver(function(entries){
        for(var i=0;i<entries.length;i++){
            if(entries[i].isIntersecting){anim(entries[i].target);sio.unobserve(entries[i].target)}
        }
    },{threshold:0.5});
    cs.forEach(function(c){sio.observe(c)});
}();
</script>
</body>
</html>
