/**
 * Version Switcher — Build-time resolution (auto-discovery)
 *
 * Reads config/versionSwitcher.php (multidimensional array) and generates
 * index.tsx files that statically re-export the active version.
 *
 * Uses a GROUP_PATHS mapping to resolve config keys to filesystem directories.
 * No need to list every section manually — add a key to the config + create
 * version files and the script picks them up automatically.
 *
 * Run: node scripts/generate-version-switcher.js
 * Runs automatically as part of npm run dev/build.
 */

import fs from 'fs';
import path from 'path';

// Resolve paths relative to project root (cwd)
const ROOT = process.cwd();
const CONFIG_PATH = path.resolve(ROOT, 'config/versionSwitcher.php');

// ─── Group-to-directory mapping ──────────────────────────────────────────────
// Maps each config group to a base directory. The config KEY within the group
// becomes the subdirectory name. The script generates {baseDir}/{key}/index.tsx.
//
// Example: group 'home', key 'hero' → resources/js/pages/webpages/user/home/hero/index.tsx

const GROUP_PATHS = {
    theme: {
        // Theme components use custom path mappings (not a flat directory)
        _custom: {
            header: 'resources/js/themes/guest_default/app/header/default',
            top_header: 'resources/js/themes/guest_default/app/top-header',
            footer: 'resources/js/themes/guest_default/app/footer',
            mobile_menu: 'resources/js/themes/guest_default/app/header/mobile-menu',
            appointment: 'resources/js/themes/guest_default/app/appointment',
            dpdp_consent: 'resources/js/themes/guest_default/app/dpdp-consent',
            cta_bar: 'resources/js/themes/guest_default/app/cta-bar',
        },
    },
    pages: {
        _baseDir: 'resources/js/pages/webpages/user',
        _custom: {
            coming_soon: 'resources/js/pages/common/user/coming-soon',
            profile: 'resources/js/pages/dashboard/user/profile',
            download_app: 'resources/js/pages/webpages/user/download-app',
            fares: 'resources/js/pages/cab/user/fares',
        },
    },
    cab_home: {
        _baseDir: 'resources/js/pages/cab/user/home',
    },
    cab_routes: {
        _baseDir: 'resources/js/pages/cab/user/routes/index',
    },
    cab_route_detail: {
        _baseDir: 'resources/js/pages/cab/user/routes/detail',
    },
    cab_fleet: {
        _baseDir: 'resources/js/pages/cab/user/fleet/index',
    },
    cab_fleet_detail: {
        _baseDir: 'resources/js/pages/cab/user/fleet/detail',
    },
    product: {
        _baseDir: 'resources/js/pages/product/user/index',
    },
    product_detail: {
        _baseDir: 'resources/js/pages/product/user/detail',
    },
    service: {
        _baseDir: 'resources/js/pages/service/user/index',
    },
    service_detail: {
        _baseDir: 'resources/js/pages/service/user/detail',
    },
    pricing: {
        _baseDir: 'resources/js/pages/pricing/user/index',
    },
    pricing_checkout: {
        _baseDir: 'resources/js/pages/pricing/user/checkout',
    },
    blog: {
        _baseDir: 'resources/js/pages/blog/user/index',
    },
    blog_detail: {
        _baseDir: 'resources/js/pages/blog/user/detail',
    },
    home: {
        _baseDir: 'resources/js/pages/webpages/user/home',
    },
    ecom_home: {
        _baseDir: 'resources/js/pages/webpages/user/home/shop',
    },
    // ─── Ecom storefront + customer user pages (sections isolated per page) ───
    shop_product: {
        _baseDir: 'resources/js/pages/ecommerce/user/pages/product/index_sections',
    },
    shop_product_detail: {
        _baseDir: 'resources/js/pages/ecommerce/user/pages/product/detail_sections',
    },
    shop_category: {
        _baseDir: 'resources/js/pages/ecommerce/user/pages/product_category/sections',
    },
    shop_cart: {
        _baseDir: 'resources/js/pages/ecommerce/user/cart/sections',
    },
    shop_checkout: {
        _baseDir: 'resources/js/pages/ecommerce/user/checkout/sections',
    },
    shop_orders_index: {
        _baseDir: 'resources/js/pages/ecommerce/user/orders/index_sections',
    },
    shop_orders_show: {
        _baseDir: 'resources/js/pages/ecommerce/user/orders/show_sections',
    },
    shop_wishlist: {
        _baseDir: 'resources/js/pages/ecommerce/user/wishlist/sections',
    },
    shop_addresses: {
        _baseDir: 'resources/js/pages/ecommerce/user/addresses/index_sections',
    },
    shop_address_form: {
        _baseDir: 'resources/js/pages/ecommerce/user/addresses/form_sections',
    },
    shop_wallet: {
        _baseDir: 'resources/js/pages/wallet/user/sections',
    },
    shop_warranty_check: {
        _baseDir: 'resources/js/pages/warranty/user/warranty-check/sections',
    },
    shop_warranty_claim: {
        _baseDir: 'resources/js/pages/warranty/user/warranty-claim/sections',
    },
    shop_service_track: {
        _baseDir: 'resources/js/pages/warranty/user/service-request-track/sections',
    },
    stock_serial_numbers: {
        _baseDir: 'resources/js/pages/stock/admin/serial-numbers',
    },
    about: {
        _baseDir: 'resources/js/pages/webpages/user/about',
    },
    contact: {
        _baseDir: 'resources/js/pages/webpages/user/contact',
    },
};

// ─── Parse PHP config (multidimensional) ─────────────────────────────────────

function parsePhpConfig(configPath) {
    if (!fs.existsSync(configPath)) {
        console.warn(`  ⚠ Config file not found: ${configPath}`);
        return {};
    }

    const content = fs.readFileSync(configPath, 'utf-8');
    const values = {};
    let currentGroup = null;

    for (const line of content.split('\n')) {
        const trimmed = line.trim();

        // Match group opener: 'groupName' => [
        const groupMatch = trimmed.match(/^['"](\w+)['"]\s*=>\s*\[/);
        if (groupMatch) {
            currentGroup = groupMatch[1];
            continue;
        }

        // Match closing bracket (end of group)
        if (trimmed === '],' || trimmed === ']') {
            if (currentGroup) {
                currentGroup = null;
            }
            continue;
        }

        // Match key => value: 'key' => 'value', (also matches empty string '')
        const kvMatch = trimmed.match(/^['"](\w+)['"]\s*=>\s*['"]([^'"]*)['"]/);        if (kvMatch) {
            const key = currentGroup ? `${currentGroup}.${kvMatch[1]}` : kvMatch[1];
            values[key] = kvMatch[2];
        }
    }

    return values;
}

// ─── Resolve directory for a config key ──────────────────────────────────────

function resolveDir(group, key) {
    const groupConfig = GROUP_PATHS[group];
    if (!groupConfig) return null;

    // Custom path mapping (theme group has non-standard paths)
    if (groupConfig._custom && groupConfig._custom[key]) {
        return groupConfig._custom[key];
    }

    // Standard: baseDir + key as subfolder
    if (groupConfig._baseDir) {
        return `${groupConfig._baseDir}/${key}`;
    }

    return null;
}

// ─── Check if a directory has version files ──────────────────────────────────

function hasVersionFiles(dirPath) {
    if (!fs.existsSync(dirPath)) return false;
    const files = fs.readdirSync(dirPath);
    return files.some(f => /^(v\d+|version\d+)\.tsx$/.test(f));
}

// ─── Generate index.tsx content ──────────────────────────────────────────────

function generateContent(version) {
    if (!version) {
        return `export default function() { return null; }\n`;
    }
    return `export { default } from './${version}';\n`;
}

// ─── Main ────────────────────────────────────────────────────────────────────

function main() {
    const config = parsePhpConfig(CONFIG_PATH);
    let generated = 0;
    let skipped = 0;

    for (const [dotKey, version] of Object.entries(config)) {
        const [group, key] = dotKey.split('.');
        if (!group || !key) continue;

        // Skip 'header' in theme group (handled by runtime ternary, not version files)
        if (group === 'theme' && key === 'header') continue;

        const dir = resolveDir(group, key);
        if (!dir) {
            skipped++;
            continue;
        }

        const fullDir = path.resolve(ROOT, dir);
        const siblingEdit = path.join(fullDir, 'edit');
        const dirsToGenerate = [fullDir];
        if (hasVersionFiles(siblingEdit)) {
            dirsToGenerate.push(siblingEdit);
        }

        if (!hasVersionFiles(fullDir)) {
            skipped++;
            continue;
        }

        for (const genDir of dirsToGenerate) {
            const label = path.relative(ROOT, genDir);

            // Empty version = disabled, generate null export
            if (!version) {
                const indexPath = path.resolve(genDir, 'index.tsx');
                const content = generateContent(version);
                const existing = fs.existsSync(indexPath) ? fs.readFileSync(indexPath, 'utf-8') : '';
                if (existing !== content) {
                    fs.writeFileSync(indexPath, content);
                    console.log(`  ✓ ${group}.${key} (${label}): disabled`);
                    generated++;
                }
                continue;
            }

            // Verify the target version file exists
            const versionFile = path.resolve(genDir, `${version}.tsx`);
            if (!fs.existsSync(versionFile)) {
                console.warn(`  ⚠ ${group}.${key}: file ${version}.tsx not found in ${label}`);
                continue;
            }

            const indexPath = path.resolve(genDir, 'index.tsx');
            const content = generateContent(version);

            // Only write if content changed
            const existing = fs.existsSync(indexPath) ? fs.readFileSync(indexPath, 'utf-8') : '';
            if (existing !== content) {
                fs.writeFileSync(indexPath, content);
                console.log(`  ✓ ${group}.${key} (${label}): ${version}`);
                generated++;
            }
        }
    }

    if (generated === 0) {
        console.log('  ✓ All version switcher files up to date');
    } else {
        console.log(`  → Generated ${generated} file(s)`);
    }
}

console.log('[version-switcher]');
main();
