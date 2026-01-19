function kulinoApp(gamesData, categoriesData, productsData, newsData) {
    return {
        // State variables
        walletModalOpen: false,
        buyModalOpen: false,
        kulinoMerchModalOpen: false,
        mobileNavOpen: false,
        activeCategory: "all",
        selectedProduct: null,
        connectedWallet: null,
        copiedContract: false,
        
        // Buy Form
        buyForm: {
            qty: 1,
            size: "",
            payment: "khc"
        },
        
        currentSlide: 0,

        // Swap Form
        swapForm: {
            fromToken: 'SOL',
            fromAmount: 1,
            toToken: 'KHC',
            toAmount: 1000,
            rate: 1000
        },

        // Supported Tokens for Swap
        swapTokens: [
            { id: 'SOL', name: 'Solana', symbol: 'SOL', logo: 'https://cryptologos.cc/logos/solana-sol-logo.png?v=026' },
            { id: 'BTC', name: 'Bitcoin', symbol: 'BTC', logo: 'https://cryptologos.cc/logos/bitcoin-btc-logo.png?v=026' },
            { id: 'ETH', name: 'Ethereum', symbol: 'ETH', logo: 'https://cryptologos.cc/logos/ethereum-eth-logo.png?v=026' },
            { id: 'XRP', name: 'XRP', symbol: 'XRP', logo: 'https://cryptologos.cc/logos/xrp-xrp-logo.png?v=026' },
            { id: 'SUI', name: 'Sui', symbol: 'SUI', logo: 'https://cryptologos.cc/logos/sui-sui-logo.png?v=026' },
            { id: 'MATIC', name: 'Polygon', symbol: 'MATIC', logo: 'https://cryptologos.cc/logos/polygon-matic-logo.png?v=026' },
            { id: 'USDC', name: 'USD Coin', symbol: 'USDC', logo: 'https://cryptologos.cc/logos/usd-coin-usdc-logo.png?v=026' },
            { id: 'USDT', name: 'Tether', symbol: 'USDT', logo: 'https://cryptologos.cc/logos/tether-usdt-logo.png?v=026' },
            { id: 'PUMP', name: 'Pump', symbol: 'PUMP', logo: 'https://i.ibb.co.com/7t1165y/pump.png' }, // Custom or placeholder
        ],
        
        get selectedSwapToken() {
            return this.swapTokens.find(t => t.symbol === this.swapForm.fromToken) || this.swapTokens[0];
        },

        // Contract address
        coinContract: "E5chNtjGFvCMVYoTwcP9DtrdMdctRCGdGahAAhnHbHc1",
        
        // Swap Form
        swapForm: {
            fromToken: 'SOL',
            fromAmount: 1,
            toToken: 'KHC',
            toAmount: 1000,
            rate: 1000 // 1 SOL = 1000 KHC
        },
        
        get swapButtonLabel() {
            if (!this.connectedWallet) return "Connect Wallet";
            return "Swap Token";
        },

        // Wallet options
        wallets: [
            { id: "metamask", name: "MetaMask", desc: "Browser Extension", color: "bg-orange-500" },
            { id: "phantom", name: "Phantom", desc: "Solana Wallet", color: "bg-purple-500" },
            { id: "okx", name: "OKX Wallet", desc: "Web3 Wallet", color: "bg-black" },
            { id: "bybit", name: "Bybit Wallet", desc: "Web3 Wallet", color: "bg-yellow-500" },
        ],

        // Payment methods
        paymentMethods: [
            { id: "khc", name: "KHC", label: "KHC", logo: '/images/logo.png' },
            { id: "qris", name: "QRIS", label: "QRIS", logo: '/images/qris.png' },
            { id: "bank", name: "Bank Transfer", label: "BANK", logo: 'https://cdn-icons-png.flaticon.com/512/2830/2830284.png' },
        ],

        // Partners data
        partners: [
            { id: 1, name: "Binance", color: "bg-yellow-500" },
            { id: 2, name: "Polygon", color: "bg-purple-500" },
            { id: 3, name: "OpenSea", color: "bg-blue-500" },
            { id: 4, name: "Rarible", color: "bg-yellow-400" },
            { id: 5, name: "Magic Eden", color: "bg-violet-500" },
        ],

        // Games data
        games: gamesData || [],
        // Categories
        categories: categoriesData || [],
        // Products data
        products: productsData || [],
        // News data
        news: newsData || [],

        // Computed properties
        get connectedWalletLabel() {
            if (!this.connectedWallet) return "Connect Wallet";
            return this.connectedWallet.shortAddress || this.connectedWallet.name;
        },

        get filteredProducts() {
            if (this.activeCategory === "all") return this.products;
            return this.products.filter((p) => p.category_id === this.activeCategory);
        },

        get subtotalLabel() {
            if (!this.selectedProduct) return "0 KHC";
            const price = parseFloat(this.selectedProduct.price_khc) || 0;
            const total = price * this.buyForm.qty;
            return `${total} KHC`;
        },

        get subtotalFiatLabel() {
            if (!this.selectedProduct) return "$0";
            const price = parseFloat(this.selectedProduct.price_usd) || 0;
            const total = price * this.buyForm.qty;
            return `≈ $${total.toFixed(2)}`;
        },
        
        get formattedProductPrice() {
             if(!this.selectedProduct) return "";
             const price = parseFloat(this.selectedProduct.price_usd) || 0;
             return `≈ $${price.toFixed(2)}`;
        },

        // Methods
        init() {
            // Set current year in footer
            const yearEl = document.getElementById("year");
            if (yearEl) yearEl.textContent = new Date().getFullYear();
        },

        openWalletModal() {
            this.walletModalOpen = true;
        },

        async connectWallet(wallet) {
            this.walletModalOpen = false;
            
            // Detect Device OS
            const getMobileOS = () => {
                const ua = navigator.userAgent || navigator.vendor || window.opera;
                if (/android/i.test(ua)) return "android";
                if (/iPad|iPhone|iPod/.test(ua) && !window.MSStream) return "ios";
                return "desktop";
            };
            const os = getMobileOS();

            // Download Links
            const getDownloadLink = (id) => {
                 const links = {
                     metamask: {
                         android: 'https://play.google.com/store/apps/details?id=io.metamask',
                         ios: 'https://apps.apple.com/us/app/metamask/id1438144202',
                         desktop: 'https://metamask.io/download/'
                     },
                     phantom: {
                         android: 'https://play.google.com/store/apps/details?id=app.phantom',
                         ios: 'https://apps.apple.com/us/app/phantom-solana-wallet/id1598432977',
                         desktop: 'https://phantom.app/download'
                     },
                     okx: {
                         android: 'https://play.google.com/store/apps/details?id=com.okinc.okex.gp',
                         ios: 'https://apps.apple.com/us/app/okx-buy-bitcoin-eth-crypto/id1327268470',
                         desktop: 'https://www.okx.com/web3'
                     },
                     bybit: {
                        android: 'https://play.google.com/store/apps/details?id=com.bybit.app',
                        ios: 'https://apps.apple.com/us/app/bybit-buy-bitcoin-crypto/id1488296918',
                        desktop: 'https://www.bybit.com/en-US/web3/'
                     }
                 };
                 return links[id]?.[os] || links[id]?.desktop;
            };

            // Provider Detection & Connection
            let provider = null;
            let account = null;
            let balance = '0';
            let currency = 'ETH';

            try {
                if (wallet.id === 'phantom') {
                    // Solana logic
                     if (window.solana && window.solana.isPhantom) {
                        const resp = await window.solana.connect();
                        account = resp.publicKey.toString();
                        currency = 'SOL';
                        
                        // Fetch SOL Balance
                        try {
                            const connection = new solanaWeb3.Connection(solanaWeb3.clusterApiUrl('mainnet-beta'));
                            const publicKey = new solanaWeb3.PublicKey(account);
                            const lamports = await connection.getBalance(publicKey);
                            balance = (lamports / solanaWeb3.LAMPORTS_PER_SOL).toFixed(4);
                        } catch (err) {
                            console.error("Failed to fetch SOL balance", err);
                        }

                    } else {
                        throw new Error("Extension not found");
                    }
                } else {
                    // EVM Logic (MetaMask, OKX, Bybit)
                    let ethereum = window.ethereum;
                    
                    if (wallet.id === 'okx') {
                         if (window.okxwallet) {
                             ethereum = window.okxwallet;
                         } else {
                             // Fallback or explicit check if user wants only OKX but generic inject is conflicting
                             // Just stick to window.ethereum if generic, but prefer okxwallet namespace
                             throw new Error("Extension not found");
                         }
                    } else if (wallet.id === 'bybit' && window.bybitWallet) {
                        ethereum = window.bybitWallet;
                    }
                    
                    if (ethereum) {
                        const web3 = new Web3(ethereum);
                        const accounts = await ethereum.request({ method: 'eth_requestAccounts' });
                        account = accounts[0];
                        
                        // Fetch Balance
                        const wei = await web3.eth.getBalance(account);
                        balance = web3.utils.fromWei(wei, 'ether');
                        balance = parseFloat(balance).toFixed(4);
                        
                        if(wallet.id === 'okx' || wallet.id === 'bybit') {
                             // Try to detect chain? For now default ETH
                             // OKX supports multi-chain, so it might return different things based on active network
                        }

                    } else {
                         throw new Error("Extension not found");
                    }
                }

                // Success
                this.connectedWallet = {
                    ...wallet,
                    address: account,
                    shortAddress: account.slice(0, 6) + '...' + account.slice(-4),
                    balance: balance,
                    currency: currency
                };

                // Notify User
                const Toast = Swal.mixin({
                    toast: true,
                    position: "top-end",
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    background: '#0f172a',
                    color: '#fff',
                    didOpen: (toast) => {
                      toast.onmouseenter = Swal.stopTimer;
                      toast.onmouseleave = Swal.resumeTimer;
                    }
                });
                Toast.fire({
                    icon: "success",
                    title: `Connected to ${wallet.name}`
                });

            } catch (error) {
                console.warn(error);
                // Show SweetAlert Download Modal
                Swal.fire({
                    title: `<span class="text-white">${wallet.name} Not Found</span>`,
                    html: `<p class="text-slate-300 text-sm">Please install the ${wallet.name} extension/app to continue.</p>`,
                    icon: 'warning',
                    background: '#1e293b',
                    showCancelButton: true,
                    confirmButtonText: 'Download Now',
                    confirmButtonColor: '#6366f1',
                    cancelButtonColor: '#334155',
                    reverseButtons: true,
                    customClass: {
                        popup: 'border border-slate-700 rounded-2xl shadow-xl'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.open(getDownloadLink(wallet.id), '_blank');
                    }
                });
            }
        },

        copyContract() {
            navigator.clipboard.writeText(this.coinContract);
            this.copiedContract = true;
            setTimeout(() => { this.copiedContract = false; }, 2000);
        },

        setActiveCategory(categoryId) { this.activeCategory = categoryId; },
        
        categoryName(categoryId) {
            const cat = this.categories.find((c) => c.id === categoryId);
            return cat ? cat.name : "";
        },

        categoryDot(categoryId) {
            const cat = this.categories.find((c) => c.id === categoryId);
            return cat ? cat.dot : "bg-slate-400";
        },

        openBuyProduct(product) {
            this.selectedProduct = {
                ...product,
                priceLabel: `${product.price_khc} KHC`,
                fiatLabel: product.price_usd ? `$${parseFloat(product.price_usd).toFixed(2)}` : '$0',
            };
            this.buyForm.qty = 1;
            this.buyForm.size = "";
            this.buyForm.payment = "khc";
            this.currentSlide = 0;
            this.buyModalOpen = true;
        },

        closeBuyProduct() {
            this.buyModalOpen = false;
            setTimeout(() => { this.selectedProduct = null; }, 200);
        },

        getPaymentLabel(paymentId) {
            const method = this.paymentMethods.find((m) => m.id === paymentId);
            return method ? method.label : "";
        },

        async submitBuy() {
            // Send data to backend to add to session cart
            try {
                const response = await fetch('/cart/add', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    body: JSON.stringify({
                        ...this.selectedProduct,
                        qty: this.buyForm.qty
                    })
                });

                if (response.ok) {
                     window.location.href = '/cart';
                } else {
                    console.error('Failed to add to cart');
                    alert('Gagal menambahkan ke keranjang. Silakan coba lagi.');
                }
            } catch (err) {
                console.error(err);
                alert('Terjadi kesalahan koneksi.');
            }
        },

        calculateSwap() {
             this.swapForm.toAmount = this.swapForm.fromAmount * this.swapForm.rate;
        },
        
        async executeSwap() {
            if (!this.connectedWallet) {
                this.walletModalOpen = true;
                return;
            }
            
            // Mock Swap Process
            Swal.fire({
                title: 'Processing Swap...',
                html: `Swapping ${this.swapForm.fromAmount} ${this.swapForm.fromToken} to ${this.swapForm.toAmount} KHC`,
                timer: 2000,
                timerProgressBar: true,
                background: '#1e293b',
                color: '#fff',
                didOpen: () => {
                    Swal.showLoading();
                }
            }).then(() => {
                Swal.fire({
                    icon: 'success',
                    title: 'Swap Successful!',
                    text: `You received ${this.swapForm.toAmount} KHC`,
                    background: '#1e293b',
                    color: '#fff'
                });
            });
        }
    };
}
