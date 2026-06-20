<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($page) ? 'Edit Page' : 'Create Page' }} - Page Builder</title>
    
    <!-- GrapesJS CSS -->
    <link rel="stylesheet" href="https://unpkg.com/grapesjs/dist/css/grapes.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow: hidden;
        }
        
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            animation: fadeIn 0.3s;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .modal-content {
            background-color: white;
            margin: 8% auto;
            padding: 0;
            border-radius: 12px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            animation: slideDown 0.3s;
        }
        
        @keyframes slideDown {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        .modal-header {
            background: #343A40;
            color: white;
            padding: 20px 25px;
            border-radius: 12px 12px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-header h2 {
            font-size: 22px;
            font-weight: 600;
            margin: 0;
        }
        
        .close {
            color: white;
            font-size: 32px;
            font-weight: bold;
            cursor: pointer;
            line-height: 1;
            transition: all 0.3s;
        }
        
        .close:hover {
            transform: rotate(90deg);
        }
        
        .modal-body {
            padding: 30px 25px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 8px;
            font-size: 14px;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s;
            font-family: inherit;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .form-group input.error {
            border-color: #e74c3c;
        }
        
        .form-group .error-message {
            color: #e74c3c;
            font-size: 13px;
            margin-top: 5px;
            display: none;
        }
        
        .form-group input.error + .error-message {
            display: block;
        }
        
        .form-group small {
            display: block;
            color: #7f8c8d;
            font-size: 12px;
            margin-top: 5px;
        }
        
        .slug-preview {
            background: #f8f9fa;
            padding: 10px 15px;
            border-radius: 6px;
            font-size: 13px;
            color: #666;
            margin-top: 8px;
            font-family: 'Courier New', monospace;
        }
        
        .modal-footer {
            padding: 20px 25px;
            border-top: 1px solid #e0e0e0;
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }
        
        .modal-footer .btn {
            padding: 12px 30px;
        }

        .navbar {
            background: #343A40;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            height: 60px;
        }
        
        .navbar h1 {
            font-size: 22px;
            font-weight: 600;
        }
        
        .navbar-buttons {
            display: flex;
            gap: 8px;
        }
        
        .btn {
            padding: 8px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.3s;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        
        .btn-primary {
            background: #3498db;
            color: white;
        }
        
        .btn-success {
            background: #27ae60;
            color: white;
        }
        
        .btn-secondary {
            background: #95a5a6;
            color: white;
        }
        
        .editor-row {
            display: flex;
            justify-content: flex-start;
            align-items: stretch;
            flex-wrap: nowrap;
            height: calc(100vh - 60px);
        }

        .editor-canvas {
            flex-grow: 1;
            position: relative;
            overflow: hidden;
        }

        .panel__right {
            flex-basis: 250px;
            position: relative;
            overflow-y: auto;
            background-color: #f8f9fa;
            border-left: 1px solid #ddd;
        }

        .panel__left {
            flex-basis: 220px;
            position: relative;
            overflow-y: auto;
            background-color: #2c3e50;
            border-right: 1px solid #ddd;
        }

        #gjs {
            border: none;
            height: 100%;
            width: 100%;
        }
        
        .gjs-cv-canvas {
            background-color: #ffffff;
            height: 100% !important;
            width: 100% !important;
            top: 0 !important;
            left: 0 !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        
        .gjs-frame {
            height: 100% !important;
            width: 100% !important;
            top: 0 !important;
            left: 0 !important;
        }
        
        .gjs-cv-canvas__frames {
            height: 100% !important;
            width: 100% !important;
        }
        
        .gjs-block {
            width: auto;
            height: auto;
            min-height: 55px;
            padding: 8px;
            margin: 5px;
            background-color: #34495e;
            border-radius: 4px;
            transition: all 0.3s;
        }
        
        .gjs-block:hover {
            background-color: #435a70;
            transform: translateY(-2px);
        }
        
        .gjs-block-label {
            font-size: 12px;
            color: white;
        }
        
        .gjs-one-bg {
            background-color: #2c3e50;
        }
        
        .gjs-two-color {
            color: #3498db;
        }
        
        .gjs-three-bg {
            background-color: #34495e;
            color: white;
        }
        
        .gjs-four-color,
        .gjs-four-color-h:hover {
            color: #3498db;
        }
        
        .gjs-category-title {
            background-color: #1a252f;
            color: white;
            padding: 10px;
            font-size: 13px;
            font-weight: 600;
            border-bottom: 2px solid #3498db;
        }
        
        h3 {
            padding: 12px;
            margin: 0;
            font-weight: 600;
            background: #667eea;
            color: white;
            font-size: 14px;
        }
        
        .gjs-sm-sector-title {
            background-color: #667eea;
            color: white;
            padding: 8px 10px;
            font-size: 12px;
        }
        
        .gjs-sm-property {
            font-size: 12px;
        }
    </style>
</head>
<body>
    <!-- Top Navbar -->
    <div class="navbar">
        <h1>{{ isset($page) ? 'Edit: ' . $page->title : 'Create New Page' }}</h1>
        <div class="navbar-buttons">
            <button class="btn btn-secondary" onclick="clearPage()">Clear</button>
            <button class="btn btn-primary" onclick="previewPage()">Preview</button>
            <button class="btn btn-success" onclick="savePage()">{{ isset($page) ? 'Update' : 'Save' }}</button>
        </div>
    </div>

    <!-- Editor Container -->
    <div class="editor-row">
        <div class="panel__left">
            <div id="blocks"></div>
        </div>

        <div class="editor-canvas">
            <div id="gjs"></div>
        </div>

        <div class="panel__right">
            <h3>Settings</h3>
            <div id="styles-container"></div>
            <div id="trait-container"></div>
        </div>
    </div>

    <!-- Save Modal -->
    <div id="saveModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Save Page</h2>
                <span class="close" onclick="closeSaveModal()">&times;</span>
            </div>
            <div class="modal-body">
                <form id="saveForm" onsubmit="submitSavePage(event)">
                    <div class="form-group">
                        <label for="pageTitle">Page Title *</label>
                        <input 
                            type="text" 
                            id="pageTitle" 
                            name="title" 
                            placeholder="Enter page title (e.g., About Us, Contact Page)"
                            required
                            value="{{ isset($page) ? $page->title : '' }}"
                        >
                        <span class="error-message">Title must be unique</span>
                        <small>This will be displayed as the page title</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="pageSlug">Slug *</label>
                        <input 
                            type="text" 
                            id="pageSlug" 
                            name="slug" 
                            placeholder="page-slug"
                            required
                            value="{{ isset($page) ? $page->slug : '' }}"
                        >
                        <span class="error-message">Slug must be unique</span>
                        <small>URL-friendly version (lowercase, hyphens only)</small>
                        <div class="slug-preview">
                            URL: <strong>{{ url('/') }}/page/<span id="slugPreview">your-page-slug</span></strong>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeSaveModal()">Cancel</button>
                <button type="submit" form="saveForm" class="btn btn-success" id="submitSaveBtn">
                    {{ isset($page) ? 'Update Page' : 'Save Page' }}
                </button>
            </div>
        </div>
    </div>

    <!-- GrapesJS JS -->
    <script src="https://unpkg.com/grapesjs"></script>

    <script>
        // Page data from Laravel
        const pageData = @json($page ?? null);
        const isEditMode = pageData !== null;
        
        // Initialize GrapesJS Editor
        const editor = grapesjs.init({
            container: '#gjs',
            height: '100%',
            width: 'auto',
            fromElement: false,
            
            storageManager: {
                type: 'local',
                autosave: false,
                autoload: false,
            },
            
            blockManager: {
                appendTo: '#blocks',
            },
            
            styleManager: {
                appendTo: '#styles-container',
                sectors: [
                    {
                        name: 'Typography',
                        open: true,
                        buildProps: ['font-family', 'font-size', 'font-weight', 'letter-spacing', 'color', 'line-height', 'text-align', 'text-decoration'],
                        properties: [
                            {
                                type: 'slider',
                                property: 'font-size',
                                defaults: '16',
                                units: ['px', 'em', 'rem'],
                                min: 8,
                                max: 100,
                            },
                            {
                                property: 'color',
                                type: 'color',
                            },
                            {
                                property: 'text-align',
                                type: 'radio',
                                defaults: 'left',
                                list: [
                                    { value: 'left', title: 'Left' },
                                    { value: 'center', title: 'Center' },
                                    { value: 'right', title: 'Right' },
                                    { value: 'justify', title: 'Justify' },
                                ],
                            },
                        ]
                    },
                    {
                        name: 'Dimension',
                        open: false,
                        buildProps: ['width', 'height', 'max-width', 'min-height', 'padding', 'margin'],
                        properties: [
                            {
                                property: 'width',
                                type: 'slider',
                                defaults: 'auto',
                                units: ['px', '%', 'vw'],
                                min: 0,
                                max: 1000,
                            },
                            {
                                property: 'height',
                                type: 'slider',
                                defaults: 'auto',
                                units: ['px', '%', 'vh'],
                                min: 0,
                                max: 1000,
                            }
                        ]
                    },
                    {
                        name: 'Background',
                        open: false,
                        buildProps: ['background-color', 'background'],
                        properties: [
                            {
                                property: 'background-color',
                                type: 'color',
                            }
                        ]
                    },
                    {
                        name: 'Border',
                        open: false,
                        buildProps: ['border-radius', 'border', 'box-shadow'],
                        properties: [
                            {
                                property: 'border-radius',
                                type: 'slider',
                                defaults: '0',
                                units: ['px', '%'],
                                min: 0,
                                max: 100,
                            }
                        ]
                    }
                ]
            },
            
            traitManager: {
                appendTo: '#trait-container',
            },
            
            layerManager: {
                appendTo: false
            },
            
            canvas: {
                styles: ['https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css'],
                scripts: [],
            },
            
            panels: {
                defaults: []
            },
            
            deviceManager: {
                devices: [
                    {
                        name: 'Desktop',
                        width: '',
                    },
                    {
                        name: 'Tablet',
                        width: '768px',
                    },
                    {
                        name: 'Mobile',
                        width: '320px',
                    }
                ]
            },
            
            noticeOnUnload: false,
        });

        // Add blocks
                editor.BlockManager.add('heading-1', {
            label: 'H1 Heading',
            category: 'Basic',
            content: '<h1 style="padding: 20px; font-size: 42px; color: #2c3e50; font-weight: 700;">Main Heading</h1>',
        });

        editor.BlockManager.add('heading-2', {
            label: 'H2 Heading',
            category: 'Basic',
            content: '<h2 style="padding: 15px; font-size: 32px; color: #34495e; font-weight: 600;">Sub Heading</h2>',
        });

        editor.BlockManager.add('heading-3', {
            label: 'H3 Heading',
            category: 'Basic',
            content: '<h3 style="padding: 12px; font-size: 24px; color: #34495e; font-weight: 600;">Section Heading</h3>',
        });

        editor.BlockManager.add('paragraph', {
            label: 'Paragraph',
            category: 'Basic',
            content: '<p style="padding: 15px; line-height: 1.8; color: #555; font-size: 16px;">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris.</p>',
        });

        editor.BlockManager.add('text', {
            label: 'Text',
            category: 'Basic',
            content: '<div style="padding: 10px; color: #333;">Simple text block</div>',
        });

        // LINKS CATEGORY
        editor.BlockManager.add('link-simple', {
            label: 'Simple Link',
            category: 'Links',
            content: '<a href="#" style="color: #3498db; text-decoration: none; padding: 5px; font-weight: 500;">Click here</a>',
        });

        editor.BlockManager.add('link-button', {
            label: 'Button Link',
            category: 'Links',
            content: '<a href="#" style="display: inline-block; padding: 12px 30px; background: #3498db; color: white; text-decoration: none; border-radius: 6px; font-weight: 600; transition: all 0.3s;">Button Link</a>',
        });

        editor.BlockManager.add('link-gradient', {
            label: 'Gradient Link',
            category: 'Links',
            content: '<a href="#" style="display: inline-block; padding: 15px 35px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; border-radius: 8px; font-weight: 600; box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);">Gradient Button</a>',
        });

        editor.BlockManager.add('link-outline', {
            label: 'Outline Link',
            category: 'Links',
            content: '<a href="#" style="display: inline-block; padding: 12px 28px; border: 2px solid #3498db; color: #3498db; text-decoration: none; border-radius: 6px; font-weight: 600; background: transparent; transition: all 0.3s;">Outline Button</a>',
        });

        editor.BlockManager.add('link-underline', {
            label: 'Underline Link',
            category: 'Links',
            content: '<a href="#" style="color: #2c3e50; text-decoration: underline; padding: 5px; font-size: 16px; font-weight: 500;">Underlined link</a>',
        });

        // CARDS CATEGORY
        editor.BlockManager.add('card-simple', {
            label: 'Simple Card',
            category: 'Cards',
            content: '<div style="background: white; border: 1px solid #e0e0e0; border-radius: 8px; padding: 25px; margin: 15px; max-width: 350px;"><h3 style="color: #2c3e50; margin-bottom: 12px; font-size: 22px;">Card Title</h3><p style="color: #7f8c8d; line-height: 1.6; margin-bottom: 15px;">This is a simple card with basic styling. Perfect for content blocks.</p></div>',
        });

        editor.BlockManager.add('card-shadow', {
            label: 'Shadow Card',
            category: 'Cards',
            content: '<div style="background: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); padding: 30px; margin: 15px; max-width: 380px; transition: all 0.3s;"><h3 style="color: #2c3e50; margin-bottom: 15px; font-size: 24px;">Shadow Card</h3><p style="color: #7f8c8d; line-height: 1.6; margin-bottom: 20px;">Card with elegant shadow effect. Hover to see the effect.</p><a href="#" style="color: #3498db; font-weight: 600; text-decoration: none;">Learn More →</a></div>',
        });

        editor.BlockManager.add('card-image', {
            label: 'Image Card',
            category: 'Cards',
            content: '<div style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1); max-width: 350px; margin: 15px;"><img src="https://via.placeholder.com/350x200/667eea/ffffff?text=Image" style="width: 100%; height: 200px; object-fit: cover;"/><div style="padding: 25px;"><h3 style="color: #2c3e50; margin-bottom: 12px; font-size: 20px;">Image Card</h3><p style="color: #7f8c8d; line-height: 1.6; margin-bottom: 15px;">Card with image at the top.</p><a href="#" style="display: inline-block; padding: 10px 20px; background: #3498db; color: white; text-decoration: none; border-radius: 6px; font-size: 14px;">View Details</a></div></div>',
        });

        editor.BlockManager.add('card-gradient', {
            label: 'Gradient Card',
            category: 'Cards',
            content: '<div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 12px; padding: 35px; margin: 15px; max-width: 380px; color: white; box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);"><h3 style="color: white; margin-bottom: 15px; font-size: 24px; font-weight: 700;">Gradient Card</h3><p style="color: rgba(255,255,255,0.9); line-height: 1.6; margin-bottom: 20px;">Beautiful gradient card with vibrant colors.</p><a href="#" style="display: inline-block; padding: 12px 25px; background: white; color: #667eea; text-decoration: none; border-radius: 6px; font-weight: 600;">Get Started</a></div>',
        });

        editor.BlockManager.add('card-pricing', {
            label: 'Pricing Card',
            category: 'Cards',
            content: '<div style="background: white; border: 2px solid #e0e0e0; border-radius: 12px; padding: 35px; margin: 15px; max-width: 320px; text-align: center;"><h4 style="color: #3498db; font-size: 16px; font-weight: 600; margin-bottom: 10px;">BASIC PLAN</h4><h2 style="color: #2c3e50; font-size: 42px; font-weight: 700; margin-bottom: 5px;">$29<span style="font-size: 18px; color: #7f8c8d;">/mo</span></h2><p style="color: #7f8c8d; margin-bottom: 25px; font-size: 14px;">Perfect for getting started</p><ul style="list-style: none; padding: 0; margin-bottom: 25px; text-align: left;"><li style="padding: 8px 0; color: #555;">✓ Feature one</li><li style="padding: 8px 0; color: #555;">✓ Feature two</li><li style="padding: 8px 0; color: #555;">✓ Feature three</li></ul><a href="#" style="display: block; padding: 14px; background: #3498db; color: white; text-decoration: none; border-radius: 8px; font-weight: 600;">Choose Plan</a></div>',
        });

        // LAYOUT CATEGORY
        editor.BlockManager.add('section', {
            label: 'Section',
            category: 'Layout',
            content: '<section style="padding: 60px 20px; background-color: #f8f9fa;"><div style="max-width: 1200px; margin: 0 auto;"><h2 style="font-size: 36px; margin-bottom: 20px; color: #2c3e50; text-align: center;">Section Title</h2><p style="font-size: 18px; color: #666; text-align: center;">Section content goes here</p></div></section>',
        });

        editor.BlockManager.add('container', {
            label: 'Container',
            category: 'Layout',
            content: '<div style="max-width: 1200px; margin: 0 auto; padding: 40px 20px; background-color: white;"><p style="color: #555;">Container content - max width 1200px</p></div>',
        });

        editor.BlockManager.add('columns-2', {
            label: '2 Columns',
            category: 'Layout',
            content: '<div style="display: flex; gap: 30px; padding: 30px; flex-wrap: wrap;"><div style="flex: 1; min-width: 250px; background-color: #f8f9fa; padding: 25px; border-radius: 8px;"><h3 style="color: #2c3e50; margin-bottom: 12px;">Column 1</h3><p style="color: #666;">Content here</p></div><div style="flex: 1; min-width: 250px; background-color: #f8f9fa; padding: 25px; border-radius: 8px;"><h3 style="color: #2c3e50; margin-bottom: 12px;">Column 2</h3><p style="color: #666;">Content here</p></div></div>',
        });

        editor.BlockManager.add('columns-3', {
            label: '3 Columns',
            category: 'Layout',
            content: '<div style="display: flex; gap: 25px; padding: 30px; flex-wrap: wrap;"><div style="flex: 1; min-width: 200px; background-color: #f8f9fa; padding: 25px; border-radius: 8px; text-align: center;"><h4 style="color: #2c3e50; margin-bottom: 10px;">Column 1</h4><p style="color: #666; font-size: 14px;">Content</p></div><div style="flex: 1; min-width: 200px; background-color: #f8f9fa; padding: 25px; border-radius: 8px; text-align: center;"><h4 style="color: #2c3e50; margin-bottom: 10px;">Column 2</h4><p style="color: #666; font-size: 14px;">Content</p></div><div style="flex: 1; min-width: 200px; background-color: #f8f9fa; padding: 25px; border-radius: 8px; text-align: center;"><h4 style="color: #2c3e50; margin-bottom: 10px;">Column 3</h4><p style="color: #666; font-size: 14px;">Content</p></div></div>',
        });

        // MEDIA CATEGORY
        editor.BlockManager.add('image', {
            label: 'Image',
            category: 'Media',
            content: '<img src="https://via.placeholder.com/800x400/667eea/ffffff?text=Your+Image" style="width: 100%; max-width: 800px; height: auto; border-radius: 8px; display: block; margin: 20px auto;"/>',
        });

        editor.BlockManager.add('video', {
            label: 'Video',
            category: 'Media',
            content: '<div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; max-width: 800px; margin: 20px auto;"><iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0; border-radius: 8px;" allowfullscreen></iframe></div>',
        });

        // MAP CATEGORY - NEW!
        editor.BlockManager.add('map-simple', {
            label: 'Simple Map',
            category: 'Map',
            content: '<div style="margin: 30px auto; max-width: 900px; padding: 20px;"><h3 style="color: #2c3e50; margin-bottom: 15px; font-size: 24px; text-align: center;">📍 Our Location</h3><div style="border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1);"><iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3620.1722958020437!2d67.06073031500326!3d24.860966084064313!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33e06651d4bbf%3A0x9cf92f44555a0c23!2sKarachi%2C%20Pakistan!5e0!3m2!1sen!2s!4v1234567890123!5m2!1sen!2s" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"></iframe></div></div>',
        });

        editor.BlockManager.add('map-with-info', {
            label: 'Map with Info',
            category: 'Map',
            content: '<div style="background: #f8f9fa; padding: 50px 20px; margin: 20px 0;"><div style="max-width: 1100px; margin: 0 auto;"><h2 style="color: #2c3e50; font-size: 32px; text-align: center; margin-bottom: 40px;">Visit Our Office</h2><div style="display: flex; gap: 30px; flex-wrap: wrap;"><div style="flex: 1; min-width: 300px;"><div style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);"><h3 style="color: #667eea; margin-bottom: 20px; font-size: 20px;">📍 Address</h3><p style="color: #555; line-height: 1.8; margin-bottom: 15px;"><strong>Head Office</strong><br>123 Business Street<br>Karachi, Pakistan<br>Postal Code: 75500</p><p style="color: #555; line-height: 1.8;"><strong>📞 Phone:</strong> +92 300 1234567<br><strong>📧 Email:</strong> info@company.com<br><strong>🕒 Hours:</strong> Mon-Fri 9AM-6PM</p></div></div><div style="flex: 1.5; min-width: 400px;"><div style="border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); height: 100%;"><iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3620.1722958020437!2d67.06073031500326!3d24.860966084064313!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33e06651d4bbf%3A0x9cf92f44555a0c23!2sKarachi%2C%20Pakistan!5e0!3m2!1sen!2s!4v1234567890123!5m2!1sen!2s" width="100%" height="100%" style="border:0; min-height: 350px;" allowfullscreen="" loading="lazy"></iframe></div></div></div></div></div>',
        });

        editor.BlockManager.add('map-locations', {
            label: 'Multiple Locations',
            category: 'Map',
            content: '<div style="padding: 60px 20px; background: white;"><div style="max-width: 1200px; margin: 0 auto;"><h2 style="color: #2c3e50; font-size: 36px; text-align: center; margin-bottom: 50px;">Our Locations</h2><div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 25px; margin-bottom: 40px;"><div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 25px; border-radius: 12px; color: white; text-align: center;"><h3 style="font-size: 22px; margin-bottom: 15px; color: white;">🏢 Karachi</h3><p style="color: rgba(255,255,255,0.9); font-size: 14px; line-height: 1.6;">123 Business St<br>Karachi, PK 75500<br>+92 300 1234567</p></div><div style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); padding: 25px; border-radius: 12px; color: white; text-align: center;"><h3 style="font-size: 22px; margin-bottom: 15px; color: white;">🏢 Lahore</h3><p style="color: rgba(255,255,255,0.9); font-size: 14px; line-height: 1.6;">456 Main Road<br>Lahore, PK 54000<br>+92 300 7654321</p></div><div style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); padding: 25px; border-radius: 12px; color: white; text-align: center;"><h3 style="font-size: 22px; margin-bottom: 15px; color: white;">🏢 Islamabad</h3><p style="color: rgba(255,255,255,0.9); font-size: 14px; line-height: 1.6;">789 Capital Ave<br>Islamabad, PK 44000<br>+92 300 9876543</p></div></div><div style="border-radius: 12px; overflow: hidden; box-shadow: 0 8px 25px rgba(0,0,0,0.1);"><iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3620.1722958020437!2d67.06073031500326!3d24.860966084064313!2m3!1f0!2f0!3f0!3m!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33e06651d4bbf%3A0x9cf92f44555a0c23!2sKarachi%2C%20Pakistan!5e0!3m2!1sen!2s!4v1234567890123!5m2!1sen!2s" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe></div></div></div>',
        });

        // FAQ CATEGORY - NEW!
        editor.BlockManager.add('faq-simple', {
            label: 'Simple FAQ',
            category: 'FAQ',
            content: '<div style="max-width: 800px; margin: 40px auto; padding: 20px;"><h2 style="color: #2c3e50; font-size: 32px; text-align: center; margin-bottom: 40px;">❓ Frequently Asked Questions</h2><div style="background: white; border: 1px solid #e0e0e0; border-radius: 8px; padding: 25px; margin-bottom: 15px;"><h3 style="color: #667eea; font-size: 18px; margin-bottom: 10px;">What is your return policy?</h3><p style="color: #666; line-height: 1.7;">We offer a 30-day money-back guarantee on all products. If you\'re not satisfied, you can return the product for a full refund.</p></div><div style="background: white; border: 1px solid #e0e0e0; border-radius: 8px; padding: 25px; margin-bottom: 15px;"><h3 style="color: #667eea; font-size: 18px; margin-bottom: 10px;">How long does shipping take?</h3><p style="color: #666; line-height: 1.7;">Standard shipping takes 3-5 business days. Express shipping is available for 1-2 day delivery at an additional cost.</p></div><div style="background: white; border: 1px solid #e0e0e0; border-radius: 8px; padding: 25px; margin-bottom: 15px;"><h3 style="color: #667eea; font-size: 18px; margin-bottom: 10px;">Do you offer customer support?</h3><p style="color: #666; line-height: 1.7;">Yes! Our customer support team is available 24/7 via email, phone, and live chat to assist you with any questions.</p></div></div>',
        });

        // editor.BlockManager.add('faq-accordion', {
        //     label: 'FAQ Accordion',
        //     category: 'FAQ',
        //     content: '<div style="background: #f8f9fa; padding: 60px 20px;"><div style="max-width: 900px; margin: 0 auto;"><h2 style="color: #2c3e50; font-size: 36px; text-align: center; margin-bottom: 20px;">Frequently Asked Questions</h2><p style="color: #666; text-align: center; margin-bottom: 50px; font-size: 16px;">Find answers to common questions about our services</p><div style="background: white; border-radius: 12px; box-shadow: 0 2px 15px rgba(0,0,0,0.08); overflow: hidden;"><details style="border-bottom: 1px solid #e0e0e0;"><summary style="padding: 25px; cursor: pointer; font-size: 18px; font-weight: 600; color: #2c3e50; background: white; transition: all 0.3s;">❓ What payment methods do you accept?</summary><div style="padding: 20px 25px; background: #f8f9fa; color: #555; line-height: 1.8;">We accept all major credit cards (Visa, MasterCard, American Express), PayPal, bank transfers, and select cryptocurrencies. All transactions are secured with SSL encryption.</div></details><details style="border-bottom: 1px solid #e0e0e0;"><summary style="padding: 25px; cursor: pointer; font-size: 18px; font-weight: 600; color: #2c3e50; background: white; transition: all 0.3s;">❓ Can I cancel my subscription anytime?</summary><div style="padding: 20px 25px; background: #f8f9fa; color: #555; line-height: 1.8;">Yes, you can cancel your subscription at any time from your account settings. There are no cancellation fees, and you\'ll retain access until the end of your billing period.</div></details><details style="border-bottom: 1px solid #e0e0e0;"><summary style="padding: 25px; cursor: pointer; font-size: 18px; font-weight: 600; color: #2c3e50; background: white; transition: all 0.3s;">❓ Do you offer refunds?</summary><div style="padding: 20px 25px; background: #f8f9fa; color: #555; line-height: 1.8;">We offer a 30-day money-back guarantee. If you\'re not satisfied with our service, contact us within 30 days of purchase for a full refund.</div></details><details style="border-bottom: 1px solid #e0e0e0;"><summary style="padding: 25px; cursor: pointer; font-size: 18px; font-weight: 600; color: #2c3e50; background: white; transition: all 0.3s;">❓ Is my data secure?</summary><div style="padding: 20px 25px; background: #f8f9fa; color: #555; line-height: 1.8;">Absolutely! We use industry-standard encryption and security measures. Your data is stored on secure servers and we never share your information with third parties.</div></details><details><summary style="padding: 25px; cursor: pointer; font-size: 18px; font-weight: 600; color: #2c3e50; background: white; transition: all 0.3s;">❓ How do I contact support?</summary><div style="padding: 20px 25px; background: #f8f9fa; color: #555; line-height: 1.8;">You can reach our support team via email at support@company.com, through our live chat (available 24/7), or by calling +92 300 1234567 during business hours.</div></details></div></div></div>',
        // });

        editor.BlockManager.add('faq-gradient', {
            label: 'Gradient FAQ',
            category: 'FAQ',
            content: '<div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 70px 20px;"><div style="max-width: 850px; margin: 0 auto;"><h2 style="color: white; font-size: 38px; text-align: center; margin-bottom: 15px; font-weight: 700;">Got Questions?</h2><p style="color: rgba(255,255,255,0.9); text-align: center; margin-bottom: 50px; font-size: 17px;">We\'ve got answers!</p><div style="background: white; border-radius: 15px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.2);"><div style="margin-bottom: 30px; padding-bottom: 30px; border-bottom: 2px solid #f0f0f0;"><h3 style="color: #667eea; font-size: 20px; margin-bottom: 12px; font-weight: 600;">🔍 How does it work?</h3><p style="color: #555; line-height: 1.8; font-size: 15px;">Our platform is designed to be intuitive and easy to use. Simply sign up, choose your plan, and start using our features immediately. No technical knowledge required!</p></div><div style="margin-bottom: 30px; padding-bottom: 30px; border-bottom: 2px solid #f0f0f0;"><h3 style="color: #667eea; font-size: 20px; margin-bottom: 12px; font-weight: 600;">💳 What are the pricing options?</h3><p style="color: #555; line-height: 1.8; font-size: 15px;">We offer flexible pricing plans to suit every need - from free starter plans to enterprise solutions. Check our pricing page for detailed information on features and costs.</p></div><div style="margin-bottom: 30px; padding-bottom: 30px; border-bottom: 2px solid #f0f0f0;"><h3 style="color: #667eea; font-size: 20px; margin-bottom: 12px; font-weight: 600;">🚀 Can I upgrade later?</h3><p style="color: #555; line-height: 1.8; font-size: 15px;">Yes! You can upgrade or downgrade your plan at any time. Changes take effect immediately, and we\'ll prorate any differences in pricing.</p></div><div><h3 style="color: #667eea; font-size: 20px; margin-bottom: 12px; font-weight: 600;">🌍 Do you offer international support?</h3><p style="color: #555; line-height: 1.8; font-size: 15px;">We provide support in multiple languages and serve customers worldwide. Our platform is available 24/7 from anywhere in the world.</p></div></div><div style="text-align: center; margin-top: 40px;"><a href="#" style="display: inline-block; padding: 16px 40px; background: white; color: #667eea; text-decoration: none; border-radius: 8px; font-weight: 700; font-size: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">View All FAQs →</a></div></div></div>',
        });

        editor.BlockManager.add('faq-two-column', {
            label: '2-Column FAQ',
            category: 'FAQ',
            content: '<div style="padding: 60px 20px; background: white;"><div style="max-width: 1200px; margin: 0 auto;"><h2 style="color: #2c3e50; font-size: 36px; text-align: center; margin-bottom: 50px;">Common Questions</h2><div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(450px, 1fr)); gap: 30px;"><div><div style="background: #f8f9fa; border-left: 4px solid #3498db; padding: 25px; border-radius: 8px; margin-bottom: 20px;"><h3 style="color: #2c3e50; font-size: 18px; margin-bottom: 12px; font-weight: 600;">📦 What\'s included in the package?</h3><p style="color: #666; line-height: 1.7; font-size: 15px;">All packages include core features, 24/7 support, regular updates, and access to our knowledge base and community forums.</p></div><div style="background: #f8f9fa; border-left: 4px solid #e74c3c; padding: 25px; border-radius: 8px; margin-bottom: 20px;"><h3 style="color: #2c3e50; font-size: 18px; margin-bottom: 12px; font-weight: 600;">⏱️ How quickly can I get started?</h3><p style="color: #666; line-height: 1.7; font-size: 15px;">You can be up and running in less than 5 minutes! Just sign up, verify your email, and you\'re ready to go.</p></div><div style="background: #f8f9fa; border-left: 4px solid #2ecc71; padding: 25px; border-radius: 8px;"><h3 style="color: #2c3e50; font-size: 18px; margin-bottom: 12px; font-weight: 600;">🔒 Is my information safe?</h3><p style="color: #666; line-height: 1.7; font-size: 15px;">Yes! We use bank-level encryption and follow strict security protocols. Your data is protected and never shared.</p></div></div><div><div style="background: #f8f9fa; border-left: 4px solid #9b59b6; padding: 25px; border-radius: 8px; margin-bottom: 20px;"><h3 style="color: #2c3e50; font-size: 18px; margin-bottom: 12px; font-weight: 600;">💬 What support options are available?</h3><p style="color: #666; line-height: 1.7; font-size: 15px;">We offer email support, live chat, phone support, video tutorials, and a comprehensive documentation center.</p></div><div style="background: #f8f9fa; border-left: 4px solid #f39c12; padding: 25px; border-radius: 8px; margin-bottom: 20px;"><h3 style="color: #2c3e50; font-size: 18px; margin-bottom: 12px; font-weight: 600;">🔄 Can I switch plans?</h3><p style="color: #666; line-height: 1.7; font-size: 15px;">Absolutely! You can change your plan at any time. Upgrades are instant, and downgrades take effect at your next billing cycle.</p></div><div style="background: #f8f9fa; border-left: 4px solid #1abc9c; padding: 25px; border-radius: 8px;"><h3 style="color: #2c3e50; font-size: 18px; margin-bottom: 12px; font-weight: 600;">👥 Do you offer team plans?</h3><p style="color: #666; line-height: 1.7; font-size: 15px;">Yes! We have special pricing for teams. Contact our sales team for custom enterprise solutions and volume discounts.</p></div></div></div></div></div>',
        });

        editor.BlockManager.add('faq-with-cta', {
            label: 'FAQ with CTA',
            category: 'FAQ',
            content: '<div style="background: linear-gradient(to bottom, #f8f9fa 0%, white 100%); padding: 70px 20px;"><div style="max-width: 900px; margin: 0 auto;"><div style="text-align: center; margin-bottom: 50px;"><h2 style="color: #2c3e50; font-size: 38px; margin-bottom: 15px; font-weight: 700;">Everything You Need to Know</h2><p style="color: #666; font-size: 17px;">Quick answers to help you get started</p></div><div style="background: white; border-radius: 15px; padding: 45px; box-shadow: 0 5px 25px rgba(0,0,0,0.08); margin-bottom: 40px;"><div style="margin-bottom: 35px;"><h3 style="color: #2c3e50; font-size: 20px; margin-bottom: 12px; display: flex; align-items: center;"><span style="background: #667eea; color: white; width: 32px; height: 32px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-right: 12px; font-size: 14px;">Q</span>Is there a free trial?</h3><p style="color: #555; line-height: 1.8; margin-left: 44px;">Yes! We offer a 14-day free trial with full access to all features. No credit card required to start.</p></div><div style="margin-bottom: 35px;"><h3 style="color: #2c3e50; font-size: 20px; margin-bottom: 12px; display: flex; align-items: center;"><span style="background: #667eea; color: white; width: 32px; height: 32px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-right: 12px; font-size: 14px;">Q</span>What happens after the trial?</h3><p style="color: #555; line-height: 1.8; margin-left: 44px;">You can choose to continue with a paid plan or your account will be paused. You won\'t be charged unless you actively subscribe.</p></div><div style="margin-bottom: 35px;"><h3 style="color: #2c3e50; font-size: 20px; margin-bottom: 12px; display: flex; align-items: center;"><span style="background: #667eea; color: white; width: 32px; height: 32px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-right: 12px; font-size: 14px;">Q</span>Can I import my existing data?</h3><p style="color: #555; line-height: 1.8; margin-left: 44px;">Yes! We provide easy import tools for most popular formats including CSV, Excel, and direct integrations with major platforms.</p></div><div><h3 style="color: #2c3e50; font-size: 20px; margin-bottom: 12px; display: flex; align-items: center;"><span style="background: #667eea; color: white; width: 32px; height: 32px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-right: 12px; font-size: 14px;">Q</span>Do you have an API?</h3><p style="color: #555; line-height: 1.8; margin-left: 44px;">Yes! Our RESTful API is well-documented and allows you to integrate our service with your existing tools and workflows.</p></div></div><div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 15px; padding: 45px; text-align: center; box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);"><h3 style="color: white; font-size: 28px; margin-bottom: 15px; font-weight: 700;">Still Have Questions?</h3><p style="color: rgba(255,255,255,0.95); font-size: 16px; margin-bottom: 30px; line-height: 1.6;">Our team is here to help you 24/7. Get in touch and we\'ll respond within minutes.</p><div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;"><a href="#" style="display: inline-block; padding: 15px 35px; background: white; color: #667eea; text-decoration: none; border-radius: 8px; font-weight: 700; font-size: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">💬 Live Chat</a><a href="#" style="display: inline-block; padding: 15px 35px; background: transparent; color: white; text-decoration: none; border-radius: 8px; font-weight: 700; font-size: 15px; border: 2px solid white;">📧 Email Us</a></div></div></div></div>',
        });


        // Load existing page data if editing
        if (isEditMode && pageData) {
            const content = pageData.content;
            if (content.html) {
                editor.setComponents(content.html);
            }
            if (content.css) {
                editor.setStyle(content.css);
            }
        }

        // Save Function - Opens Modal
        function savePage() {
            document.getElementById('saveModal').style.display = 'block';
        }

        function closeSaveModal() {
            document.getElementById('saveModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('saveModal');
            if (event.target == modal) {
                closeSaveModal();
            }
        }

        // Auto-generate slug from title
        document.getElementById('pageTitle').addEventListener('input', function(e) {
            const title = e.target.value;
            const slug = title
                .toLowerCase()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '');
            
            document.getElementById('pageSlug').value = slug;
            document.getElementById('slugPreview').textContent = slug || 'your-page-slug';
        });

        // Update slug preview when slug is edited manually
        document.getElementById('pageSlug').addEventListener('input', function(e) {
            let slug = e.target.value;
            slug = slug
                .toLowerCase()
                .replace(/[^a-z0-9-]+/g, '-')
                .replace(/^-+|-+$/g, '');
            
            e.target.value = slug;
            document.getElementById('slugPreview').textContent = slug || 'your-page-slug';
        });

        // Submit save form
        function submitSavePage(event) {
            event.preventDefault();
            
            const html = editor.getHtml();
            const css = editor.getCss();
            const components = JSON.stringify(editor.getComponents());
            const styles = JSON.stringify(editor.getStyle());
            
            const title = document.getElementById('pageTitle').value.trim();
            const slug = document.getElementById('pageSlug').value.trim();
            
            if (!title || !slug) {
                alert('Title and Slug are required!');
                return;
            }
            
            const submitData = {
                title: title,
                slug: slug,
                html: html,
                css: css,
                components: components,
                styles: styles,
                is_published: false,
                _token: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            };

            if (isEditMode) {
                submitData.id = pageData.id;
            }
            
            const saveBtn = document.getElementById('submitSaveBtn');
            const originalText = saveBtn.innerHTML;
            saveBtn.innerHTML = 'Saving...';
            saveBtn.disabled = true;
            
            fetch('{{ route("page-builder.save") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': submitData._token
                },
                body: JSON.stringify(submitData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('' + data.message);
                    if (data.redirect) {
                        window.location.href = data.redirect;
                    }
                } else {
                    if (data.errors) {
                        if (data.errors.title) {
                            document.getElementById('pageTitle').classList.add('error');
                            alert('' + data.errors.title[0]);
                        }
                        if (data.errors.slug) {
                            document.getElementById('pageSlug').classList.add('error');
                            alert('' + data.errors.slug[0]);
                        }
                    } else {
                        alert('Error: ' + data.message);
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to save page!');
            })
            .finally(() => {
                saveBtn.innerHTML = originalText;
                saveBtn.disabled = false;
            });
        }

        // Remove error class on input
        document.getElementById('pageTitle').addEventListener('input', function() {
            this.classList.remove('error');
        });
        document.getElementById('pageSlug').addEventListener('input', function() {
            this.classList.remove('error');
        });

        function previewPage() {
            const html = editor.getHtml();
            const css = editor.getCss();
            
            const previewContent = `
                <!DOCTYPE html>
                <html lang="en">
                <head>
                    <meta charset="UTF-8">
                    <meta name="viewport" content="width=device-width, initial-scale=1.0">
                    <title>Page Preview</title>
                    <style>
                        body { margin: 0; padding: 0; }
                        ${css}
                    </style>
                </head>
                <body>
                    ${html}
                </body>
                </html>
            `;
            
            const blob = new Blob([previewContent], { type: 'text/html' });
            const url = URL.createObjectURL(blob);
            window.open(url, '_blank');
        }

        function clearPage() {
            if (confirm('Are you sure you want to clear the page?')) {
                editor.setComponents('');
                editor.setStyle('');
                alert('Page cleared!');
            }
        }
    </script>
</body>
</html>