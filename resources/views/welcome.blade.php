<x-layout>
    <x-hero-section />

    <main class="container-fluid px-4 py-5">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="zn-section-label">Explore</span>
                <h2 class="zn-section-title mb-0">Trending Now</h2>
            </div>
            <a class="text-decoration-none text-secondary fw-bold small mb-2" href="#">VIEW ALL</a>
        </div>
        <div class="row g-4">
            <!-- Card 1 -->
            @foreach ($animes as $anime )
                <x-card :anime="$anime" />
            @endforeach
        </div>
        <div class="mt-5 pt-4 border-top" style="border-color: var(--zn-border) !important;">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <span class="zn-section-label">Fresh Content</span>
                    <h2 class="zn-section-title mb-0">Newly Released</h2>
                </div>
            </div>
            <div class="row g-4 pb-5">
                <!-- Additional High Density Rows -->
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="zn-card">
                        <div class="zn-card-img-wrapper">
                            <img alt="Manga Cover" class="zn-card-img" data-alt="mecha manga cover showing a giant robot standing in a ruined city, dramatic sunset background" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAXpq0KGudO5786OyzCaXLzOSJxfG2AJYbLC1cFKDjG4lZ6WZSLxTuQ9879zdsfHnFl2ABgBV9dCQyiz5g2MyrIMtY-llTm7lNHa2se6vzPzqbuPmfoetwiraxSUCKeRqpU-Q-OW2LoV02vOBypJ_VNWrd7K-afZiyEIQ505xG8UsdctjYIbhozTn8fPHCP90yEGnRq9UOO-NAtz-kN5Ix02E7g8-5k2CVFy3wipRe0E-jNo4udyuvAwzMHU8jSz_HWiAXKbJA2r0wT"/>
                            <div class="zn-card-overlay">
                                <span class="zn-card-meta">Sci-Fi</span>
                                <h3 class="zn-card-title">Zero Origin</h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="zn-card">
                        <div class="zn-card-img-wrapper">
                            <img alt="Manga Cover" class="zn-card-img" data-alt="historical manga cover with a female warrior in traditional kimono holding a katana, cherry blossoms falling" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCZ1yHlOoQI-f9dWo_CoZjs337kWG9qzgNtBq5PSGG_p4OJw4RPb290JACyGbJnPCiwktyeElJSNdJdhQzTzejMPBecndXxr91u8sAs_RhFgbL1fDqrDCoB4vbySHP8MAlg-9U5pIkNLQl0MluE2kaPiwOCzzBe1wd5vJIxDT8skyFvOqZiZwzxSwwi5kUCPaGUC7AhJBb20-RRcscgpwY5X2IkTxf_q514Rm_TXJlfkT_jhIShIP4jUW9e3gPIqfwxJ_ECSEPWWqTX"/>
                            <div class="zn-card-overlay">
                                <span class="zn-card-meta">Historical</span>
                                <h3 class="zn-card-title">Ronin Soul</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <x-bottom-navbar />
</x-layout>
