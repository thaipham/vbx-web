/**
 * VBX side surveillance cameras — fixed viewport accent.
 * Two cameras on left/right edges, vertically centered; heads track the cursor.
 * Datasheet HUD / telemetry from the source demo are omitted.
 */
(function () {
  'use strict';

  if (typeof THREE === 'undefined') {
    return;
  }

  var mount = document.getElementById('vbx-corner-cameras');
  if (!mount) {
    return;
  }

  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var isNarrow = window.matchMedia('(max-width: 720px)').matches;
  if (reduceMotion || isNarrow) {
    return;
  }

  function boot() {

          // ==========================================
          // 1. INITIALIZE SCENE, CAMERA & RENDERER
          // ==========================================
          const scene = new THREE.Scene();
          scene.background = null;

          const viewCamera = new THREE.PerspectiveCamera(38, 1, 0.1, 100);

          const renderer = new THREE.WebGLRenderer({
            antialias: true,
            alpha: true,
            powerPreference: 'high-performance'
          });
          renderer.setClearColor(0x000000, 0);
          renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
          renderer.shadowMap.enabled = true;
          renderer.shadowMap.type = THREE.PCFSoftShadowMap;
          renderer.toneMapping = THREE.ACESFilmicToneMapping;
          renderer.toneMappingExposure = 1.1;
          mount.appendChild(renderer.domElement);

          function resizeRenderer() {
            const w = window.innerWidth;
            const h = window.innerHeight;
            viewCamera.aspect = w / Math.max(h, 1);
            viewCamera.updateProjectionMatrix();
            renderer.setSize(w, h, false);
            placeSideCameras();
          }

          // ==========================================
          // 2. STUDIO LIGHTING FOR WHITE/BLACK CONTRAST
          // ==========================================
          const ambientLight = new THREE.AmbientLight(0xdbeafe, 0.65);
          scene.add(ambientLight);

          const keyLight = new THREE.DirectionalLight(0xffffff, 1.35);
          keyLight.position.set(6, 9, 8);
          keyLight.castShadow = true;
          keyLight.shadow.mapSize.width = 2048;
          keyLight.shadow.mapSize.height = 2048;
          scene.add(keyLight);

          const fillLight = new THREE.DirectionalLight(0x93c5fd, 0.65);
          fillLight.position.set(-8, 3, 6);
          scene.add(fillLight);

          const rimLight = new THREE.DirectionalLight(0x38bdf8, 0.85);
          rimLight.position.set(2, -6, -6);
          scene.add(rimLight);

          const frontLensLight = new THREE.PointLight(0xffffff, 0.55, 15);
          frontLensLight.position.set(-2, 2, 7);
          scene.add(frontLensLight);

          // ==========================================
          // 3. PROCEDURAL TEXTURES (DAHUA LOGO & FIGURE-8 BEZEL)
          // ==========================================
          function createDahuaSideLogoTexture(flipText = false) {
            const canvas = document.createElement('canvas');
            canvas.width = 1024;
            canvas.height = 512;
            const ctx = canvas.getContext('2d');

            // Pure matte white powder-coat background
            ctx.fillStyle = '#f4f6f9';
            ctx.fillRect(0, 0, canvas.width, canvas.height);

            ctx.save();
            if (flipText) {
              ctx.translate(canvas.width, 0);
              ctx.scale(-1, 1);
            }

            // Authentic grey "alhua TECHNOLOGY" wordmark positioned at the front lower curve of the hood
            ctx.fillStyle = '#7c8591';
            ctx.font = 'italic bold 92px Inter, Arial, sans-serif';
            ctx.fillText('VBX', 190, 320);

            ctx.font = '600 26px Inter, Arial, sans-serif';
            ctx.letterSpacing = '3px';
            ctx.fillText('SECURITY', 202, 355);

            ctx.restore();

            const tex = new THREE.CanvasTexture(canvas);
            tex.anisotropy = 4;
            return tex;
          }

          const dahuaLogoLeftTex = createDahuaSideLogoTexture(false);
          const dahuaLogoRightTex = createDahuaSideLogoTexture(true);

          // Create the matte black pebble texture + crisp white Figure-8 binocular contour line
          function createFrontFaceplateTexture() {
            const canvas = document.createElement('canvas');
            canvas.width = 1024;
            canvas.height = 1024;
            const ctx = canvas.getContext('2d');

            // Dark charcoal matte base
            ctx.fillStyle = '#1b1d21';
            ctx.fillRect(0, 0, 1024, 1024);

            // Subtle fine matte grain matching injection-molded bezel in photo
            for (let i = 0; i < 40000; i++) {
              const x = Math.random() * 1024;
              const y = Math.random() * 1024;
              const v = 22 + Math.floor(Math.random() * 14);
              ctx.fillStyle = `rgb(${v},${v},${v + 2})`;
              ctx.fillRect(x, y, 2, 2);
            }

            // Draw the signature white/silver Figure-8 (infinity/binocular) groove outline around top dual lenses
            // Left center: (322, 350), Right center: (702, 350), Radius ~ 196
            const lx = 320;
            const rx = 704;
            const cy = 352;
            const rOuter = 196;

            ctx.strokeStyle = '#d8dee9';
            ctx.lineWidth = 10;
            ctx.lineCap = 'round';
            ctx.lineJoin = 'round';

            // Left outer arc
            ctx.beginPath();
            ctx.arc(lx, cy, rOuter, 0.23 * Math.PI, 1.77 * Math.PI, false);
            ctx.stroke();

            // Right outer arc
            ctx.beginPath();
            ctx.arc(rx, cy, rOuter, -0.77 * Math.PI, 0.77 * Math.PI, false);
            ctx.stroke();

            // Smooth top bridge pinching inward
            ctx.beginPath();
            ctx.moveTo(lx + rOuter * Math.cos(-0.23 * Math.PI), cy + rOuter * Math.sin(-0.23 * Math.PI));
            ctx.quadraticCurveTo(512, cy - 92, rx + rOuter * Math.cos(-0.77 * Math.PI), cy + rOuter * Math.sin(-0.77 * Math.PI));
            ctx.stroke();

            // Smooth bottom bridge pinching inward
            ctx.beginPath();
            ctx.moveTo(lx + rOuter * Math.cos(0.23 * Math.PI), cy + rOuter * Math.sin(0.23 * Math.PI));
            ctx.quadraticCurveTo(512, cy + 92, rx + rOuter * Math.cos(0.77 * Math.PI), cy + rOuter * Math.sin(0.77 * Math.PI));
            ctx.stroke();

            // Inner subtle dark recessed groove inside the white line
            ctx.strokeStyle = '#0d0f12';
            ctx.lineWidth = 8;
            ctx.beginPath();
            ctx.arc(lx, cy, rOuter - 10, 0, Math.PI * 2);
            ctx.stroke();
            ctx.beginPath();
            ctx.arc(rx, cy, rOuter - 10, 0, Math.PI * 2);
            ctx.stroke();

            const tex = new THREE.CanvasTexture(canvas);
            tex.anisotropy = 4;
            return tex;
          }

          const faceplateTex = createFrontFaceplateTexture();

          // ==========================================
          // 4. SHARED MATERIALS & GEOMETRY HELPERS
          // ==========================================
          const whitePowderMat = new THREE.MeshStandardMaterial({
            color: 0xf3f5f8,
            roughness: 0.32,
            metalness: 0.08
          });

          const blackMatteMat = new THREE.MeshStandardMaterial({
            color: 0x181a1e,
            roughness: 0.65,
            metalness: 0.15
          });

          const deepBlackMat = new THREE.MeshStandardMaterial({
            color: 0x0d0e11,
            roughness: 0.45,
            metalness: 0.25
          });

          const faceplateMat = new THREE.MeshStandardMaterial({
            map: faceplateTex,
            roughness: 0.6,
            metalness: 0.1
          });

          const silverScrewMat = new THREE.MeshStandardMaterial({
            color: 0xcbd5e1,
            roughness: 0.25,
            metalness: 0.85
          });

          // Visible optical glass coating (warm amber/greenish internal reflection like reference photo)
          const visibleLensGlassMat = new THREE.MeshPhysicalMaterial({
            color: 0x1e293b,
            emissive: 0x1e2418,
            emissiveIntensity: 0.35,
            roughness: 0.05,
            metalness: 0.2,
            reflectivity: 1.0,
            clearcoat: 1.0,
            clearcoatRoughness: 0.05
          });

          // Germanium VOx Thermal window (flat metallic dark grey-silver center)
          const germaniumMat = new THREE.MeshStandardMaterial({
            color: 0x4b525c,
            roughness: 0.22,
            metalness: 0.82
          });

          // Helper to build a rounded rectangle (squircle) 2D shape matching the 87mm x 87mm cross-section
          function createSquircleShape(width, height, radius) {
            const shape = new THREE.Shape();
            const x = -width / 2;
            const y = -height / 2;
            shape.moveTo(x, y + radius);
            shape.lineTo(x, y + height - radius);
            shape.quadraticCurveTo(x, y + height, x + radius, y + height);
            shape.lineTo(x + width - radius, y + height);
            shape.quadraticCurveTo(x + width, y + height, x + width, y + height - radius);
            shape.lineTo(x + width, y + radius);
            shape.quadraticCurveTo(x + width, y, x + width - radius, y);
            shape.lineTo(x + radius, y);
            shape.quadraticCurveTo(x, y, x, y + radius);
            return shape;
          }

          // ==========================================
          // 5. BUILD ACCURATE DH-TPC-BF2120-T CAMERA
          // Scale: 1 Three.js Unit = 100 mm
          // Total Length = 238.6 mm (2.386 units)
          // Base Diameter = 90.4 mm (0.904 units, radius = 0.452)
          // Body Cross Section = 87.0 mm (0.870 units)
          // ==========================================
          const cctvHeads = [];
          const greenSensors = [];
          function createBF2120Camera(x, y, z) {
            const root = new THREE.Group();
            root.position.set(x, y, z);

            // --------------------------------------------------
            // A. WALL MOUNT ROUND BASE (Ø90.4 mm / R=0.452)
            // --------------------------------------------------
            const baseGroup = new THREE.Group();
            // Position base at the rear: z = -1.193
            baseGroup.position.z = -1.10;
            root.add(baseGroup);

            // Outer flanged plate (Ø90.4 mm)
            const basePlateGeo = new THREE.CylinderGeometry(0.452, 0.462, 0.11, 48);
            basePlateGeo.rotateX(Math.PI / 2);
            const basePlate = new THREE.Mesh(basePlateGeo, whitePowderMat);
            baseGroup.add(basePlate);

            // Stepped inner ring (Ø77 mm -> R=0.385)
            const stepRingGeo = new THREE.CylinderGeometry(0.37, 0.39, 0.08, 48);
            stepRingGeo.rotateX(Math.PI / 2);
            const stepRing = new THREE.Mesh(stepRingGeo, whitePowderMat);
            stepRing.position.z = 0.07;
            baseGroup.add(stepRing);

            // 3 Recessed Mounting Screw Pockets (120 degrees apart, matching photo)
            const holeAngles = [Math.PI * 0.58, Math.PI * 1.25, Math.PI * 1.92];
            holeAngles.forEach((ang) => {
              const hx = Math.cos(ang) * 0.355;
              const hy = Math.sin(ang) * 0.355;

              // Recessed white pocket collar
              const recessPocket = new THREE.Mesh(
                new THREE.CylinderGeometry(0.055, 0.055, 0.06, 20),
                new THREE.MeshStandardMaterial({ color: 0xd1d5db, roughness: 0.5 })
              );
              recessPocket.rotation.x = Math.PI / 2;
              recessPocket.position.set(hx, hy, 0.035);
              baseGroup.add(recessPocket);

              // Silver mounting screw head inside pocket
              const screwHead = new THREE.Mesh(
                new THREE.CylinderGeometry(0.034, 0.034, 0.04, 16),
                silverScrewMat
              );
              screwHead.rotation.x = Math.PI / 2;
              screwHead.position.set(hx, hy, 0.045);
              baseGroup.add(screwHead);

              // Dark hex socket on screw
              const screwHex = new THREE.Mesh(
                new THREE.CylinderGeometry(0.016, 0.016, 0.042, 6),
                deepBlackMat
              );
              screwHex.rotation.x = Math.PI / 2;
              screwHex.position.set(hx, hy, 0.046);
              baseGroup.add(screwHex);
            });

            // Cylindrical Bracket Stem / Collar with 2 Side-by-Side Silver Hex Locking Screws (Visible in Photo)
            const collarGeo = new THREE.CylinderGeometry(0.185, 0.21, 0.42, 36);
            collarGeo.rotateX(Math.PI / 2);
            const collar = new THREE.Mesh(collarGeo, whitePowderMat);
            collar.position.z = 0.27;
            baseGroup.add(collar);

            // Two small silver Allen/hex locking screws on the left side of the stem collar
            [-0.045, 0.045].forEach((zOff) => {
              const lockRecess = new THREE.Mesh(
                new THREE.CylinderGeometry(0.028, 0.028, 0.03, 16),
                new THREE.MeshStandardMaterial({ color: 0xcbd5e1, roughness: 0.4 })
              );
              lockRecess.rotation.z = Math.PI / 2;
              lockRecess.position.set(-0.182, 0.02, 0.28 + zOff);
              baseGroup.add(lockRecess);

              const hexCenter = new THREE.Mesh(
                new THREE.CylinderGeometry(0.013, 0.013, 0.035, 6),
                deepBlackMat
              );
              hexCenter.rotation.z = Math.PI / 2;
              hexCenter.position.set(-0.184, 0.02, 0.28 + zOff);
              baseGroup.add(hexCenter);
            });

            // Pivot knuckle joint connecting stem to camera housing
            const knuckle = new THREE.Mesh(
              new THREE.SphereGeometry(0.175, 24, 24),
              whitePowderMat
            );
            knuckle.position.set(0, 0, 0.48);
            baseGroup.add(knuckle);

            // --------------------------------------------------
            // B. ARTICULATED CAMERA HEAD GROUP (87mm × 87mm Cross-Section)
            // Rotates smoothly from the bracket pivot joint
            // --------------------------------------------------
            const headGroup = new THREE.Group();
            headGroup.position.set(0, 0, -0.62); // Pivot point at rear knuckle
            root.add(headGroup);

            // 1. Rear White Tapered Housing (Matte White Aluminum)
            // Uses squircle extrusion with a slight sculptural bottom taper toward the bracket
            const bodyWidth = 0.87;
            const bodyHeight = 0.87;
            const cornerR = 0.19;
            const squircleShape = createSquircleShape(bodyWidth, bodyHeight, cornerR);

            const whiteBodyLength = 0.94;
            const whiteBodyGeo = new THREE.ExtrudeGeometry(squircleShape, {
              depth: whiteBodyLength,
              bevelEnabled: true,
              bevelSegments: 5,
              steps: 16,
              bevelSize: 0.015,
              bevelThickness: 0.02,
              curveSegments: 24
            });

            // Sculpt vertices so the rear tapers gracefully into the bracket neck (matching datasheet side profile)
            const posAttr = whiteBodyGeo.attributes.position;
            for (let i = 0; i < posAttr.count; i++) {
              const vx = posAttr.getX(i);
              const vy = posAttr.getY(i);
              const vz = posAttr.getZ(i);
              // Normalized progress from rear (0) to front seam (1)
              const t = THREE.MathUtils.clamp(vz / whiteBodyLength, 0, 1);
              // Rear underside slopes upward smoothly like the photo
              if (vy < 0) {
                const bottomLift = (1 - t) * (1 - t) * 0.24;
                posAttr.setY(i, vy + bottomLift);
              }
              // Subtle overall taper at the very back
              const widthScale = 0.76 + 0.24 * Math.pow(t, 0.45);
              posAttr.setX(i, vx * widthScale);
            }
            whiteBodyGeo.computeVertexNormals();

            const whiteBodyMesh = new THREE.Mesh(whiteBodyGeo, whitePowderMat);
            whiteBodyMesh.position.z = 0.05;
            whiteBodyMesh.castShadow = true;
            headGroup.add(whiteBodyMesh);

            // Dark cable relief slot under the rear of the white body (visible in photo)
            const undersideSlot = new THREE.Mesh(
              new THREE.BoxGeometry(0.22, 0.08, 0.28),
              deepBlackMat
            );
            undersideSlot.position.set(0, -0.25, 0.16);
            undersideSlot.rotation.x = 0.28;
            headGroup.add(undersideSlot);

            // 2. Front Matte Black Bezel Block (Crisp vertical seam with white body at z = 1.00)
            const blackBlockLength = 0.34;
            const blackBlockGeo = new THREE.ExtrudeGeometry(squircleShape, {
              depth: blackBlockLength,
              bevelEnabled: true,
              bevelSegments: 4,
              steps: 1,
              bevelSize: 0.012,
              bevelThickness: 0.018,
              curveSegments: 24
            });
            const blackBlockMesh = new THREE.Mesh(blackBlockGeo, blackMatteMat);
            blackBlockMesh.position.z = 1.00;
            blackBlockMesh.castShadow = true;
            headGroup.add(blackBlockMesh);

            // Front flat textured faceplate with the white Figure-8 binocular line (at z = 1.362)
            const faceShape = createSquircleShape(0.84, 0.84, 0.175);
            const faceGeo = new THREE.ShapeGeometry(faceShape, 24);
            // Normalize UVs from [-0.42, 0.42] to [0, 1] so the Figure-8 texture aligns 1:1
            const uvAttr = faceGeo.attributes.uv;
            const fPos = faceGeo.attributes.position;
            for (let i = 0; i < uvAttr.count; i++) {
              const u = (fPos.getX(i) + 0.42) / 0.84;
              const v = (fPos.getY(i) + 0.42) / 0.84;
              uvAttr.setXY(i, u, v);
            }
            const faceplateMesh = new THREE.Mesh(faceGeo, faceplateMat);
            faceplateMesh.position.z = 1.362;
            headGroup.add(faceplateMesh);

            // --------------------------------------------------
            // C. OVERHANGING WHITE SUNSHIELD HOOD WITH S-CURVE & "alhua" LOGO
            // --------------------------------------------------
            const hoodGroup = new THREE.Group();
            headGroup.add(hoodGroup);

            // Build custom 3D curved hood shell wrapping the top and upper sides of the body
            // Extends from z = 0.12 (rear) to z = 1.56 (overhanging front tip)
            const hoodSegsZ = 36;
            const hoodSegsU = 32;
            const hoodThickness = 0.042;

            function buildHoodShellGeometry(isInnerLiner = false) {
              const geom = new THREE.BufferGeometry();
              const vertices = [];
              const normals = [];
              const uvs = [];
              const indices = [];

              const zStart = 0.14;
              const zEnd = 1.55;

              for (let iz = 0; iz <= hoodSegsZ; iz++) {
                const tz = iz / hoodSegsZ; // 0 = rear, 1 = front overhang tip
                const z = THREE.MathUtils.lerp(zStart, zEnd, tz);

                // Signature Dahua wave/S-curve side drop profile:
                // At rear (tz=0), side skirt is high; around middle-front (tz=0.68) it dips down lowest to hold the 'alhua' logo;
                // at very front tip (tz=1.0), it sweeps forward past the black faceplate.
                const sideDropY = 0.18 - 0.16 * Math.sin(Math.pow(tz, 0.85) * Math.PI * 0.92);
                // Slight arch rise toward the front overhang
                const topPeakY = 0.465 + 0.025 * Math.sin(tz * Math.PI * 0.7);
                const halfW = isInnerLiner ? 0.452 : 0.478;
                const yOffset = isInnerLiner ? -0.016 : 0.0;

                // Front edge curves forward at top center (tz near 1)
                for (let iu = 0; iu <= hoodSegsU; iu++) {
                  const tu = iu / hoodSegsU; // 0 = left skirt bottom, 0.5 = top center, 1 = right skirt bottom
                  const angle = (tu - 0.5) * Math.PI; // -PI/2 to +PI/2

                  // Super-ellipse arch cross-section matching squircle top + vertical side wings
                  const sinA = Math.sin(angle);
                  const cosA = Math.cos(angle);
                  const x = Math.sign(sinA) * Math.pow(Math.abs(sinA), 0.62) * halfW;
                  const archFactor = Math.pow(Math.max(0, cosA), 0.55);
                  const y = THREE.MathUtils.lerp(sideDropY, topPeakY, archFactor) + yOffset;

                  // Front overhang lip curves forward in the middle and sweeps back at the lower corners
                  const frontLipCurve = (tz > 0.72)
                    ? ((tz - 0.72) / 0.28) * 0.11 * Math.cos(angle * 0.85)
                    : 0;

                  vertices.push(x, y, z + frontLipCurve);

                  // Approximate outward normal
                  const nx = sinA * 0.8;
                  const ny = cosA;
                  const len = Math.hypot(nx, ny) || 1;
                  if (isInnerLiner) {
                    normals.push(-nx / len, -ny / len, 0);
                  } else {
                    normals.push(nx / len, ny / len, 0);
                  }

                  uvs.push(tz, 1 - tu);
                }
              }

              for (let iz = 0; iz < hoodSegsZ; iz++) {
                for (let iu = 0; iu < hoodSegsU; iu++) {
                  const a = iz * (hoodSegsU + 1) + iu;
                  const b = (iz + 1) * (hoodSegsU + 1) + iu;
                  const c = (iz + 1) * (hoodSegsU + 1) + (iu + 1);
                  const d = iz * (hoodSegsU + 1) + (iu + 1);

                  if (isInnerLiner) {
                    indices.push(a, c, b);
                    indices.push(a, d, c);
                  } else {
                    indices.push(a, b, c);
                    indices.push(a, c, d);
                  }
                }
              }

              geom.setAttribute('position', new THREE.Float32BufferAttribute(vertices, 3));
              geom.setAttribute('normal', new THREE.Float32BufferAttribute(normals, 3));
              geom.setAttribute('uv', new THREE.Float32BufferAttribute(uvs, 2));
              geom.setIndex(indices);
              geom.computeVertexNormals();
              return geom;
            }

            // White top outer shell of sunshield hood
            const outerHoodGeo = buildHoodShellGeometry(false);
            const outerHoodMesh = new THREE.Mesh(outerHoodGeo, whitePowderMat);
            outerHoodMesh.castShadow = true;
            hoodGroup.add(outerHoodMesh);

            // Matte black inner liner under the front overhang (distinctly visible in reference photo)
            const innerHoodGeo = buildHoodShellGeometry(true);
            const innerHoodMesh = new THREE.Mesh(
              innerHoodGeo,
              new THREE.MeshStandardMaterial({ color: 0x111317, roughness: 0.75, side: THREE.DoubleSide })
            );
            hoodGroup.add(innerHoodMesh);

            // Front hood rim band connecting outer white top to inner black liner
            const hoodRimCurvePoints = [];
            for (let iu = 0; iu <= hoodSegsU; iu++) {
              const tu = iu / hoodSegsU;
              const angle = (tu - 0.5) * Math.PI;
              const sinA = Math.sin(angle);
              const cosA = Math.cos(angle);
              const x = Math.sign(sinA) * Math.pow(Math.abs(sinA), 0.62) * 0.476;
              const archFactor = Math.pow(Math.max(0, cosA), 0.55);
              const y = THREE.MathUtils.lerp(0.03, 0.482, archFactor);
              const z = 1.55 + 0.11 * Math.cos(angle * 0.85);
              hoodRimCurvePoints.push(new THREE.Vector3(x, y, z));
            }
            const hoodRimPath = new THREE.CatmullRomCurve3(hoodRimCurvePoints);
            const hoodRimGeo = new THREE.TubeGeometry(hoodRimPath, 36, 0.015, 8, false);
            const hoodRimMesh = new THREE.Mesh(hoodRimGeo, whitePowderMat);
            hoodGroup.add(hoodRimMesh);

            // "alhua TECHNOLOGY" Logo Decal Plate on Right & Left Sides of the Sunshield Skirt
            // In the reference photo, the camera is viewed from its front-left (our right side on screen, +X)
            const logoPlaneGeo = new THREE.PlaneGeometry(0.52, 0.25);

            const rightLogoMat = new THREE.MeshStandardMaterial({
              map: dahuaLogoLeftTex,
              roughness: 0.32,
              metalness: 0.05,
              polygonOffset: true,
              polygonOffsetFactor: -2
            });
            const rightLogoMesh = new THREE.Mesh(logoPlaneGeo, rightLogoMat);
            rightLogoMesh.position.set(0.479, 0.195, 1.02);
            rightLogoMesh.rotation.y = Math.PI / 2;
            rightLogoMesh.rotation.z = 0.04;
            hoodGroup.add(rightLogoMesh);

            const leftLogoMat = new THREE.MeshStandardMaterial({
              map: dahuaLogoRightTex,
              roughness: 0.32,
              metalness: 0.05,
              polygonOffset: true,
              polygonOffsetFactor: -2
            });
            const leftLogoMesh = new THREE.Mesh(logoPlaneGeo, leftLogoMat);
            leftLogoMesh.position.set(-0.479, 0.195, 1.02);
            leftLogoMesh.rotation.y = -Math.PI / 2;
            leftLogoMesh.rotation.z = -0.04;
            hoodGroup.add(leftLogoMesh);

            // --------------------------------------------------
            // D. DUAL TOP LENSES (INSIDE THE WHITE FIGURE-8 OUTLINE)
            // Left (-X): Visible 2MP 4mm Lens (Multi-stepped concentric barrel + curved glass)
            // Right (+X): VOx Thermal 1mm Lens (Thick matte black housing + flat Germanium disk)
            // --------------------------------------------------
            const lensY = 0.125;
            const leftLensX = -0.162;
            const rightLensX = 0.162;
            const faceZ = 1.365;

            // 1. LEFT LENS: VISIBLE 2MP CMOS CAMERA (x = -0.162)
            const visGroup = new THREE.Group();
            visGroup.position.set(leftLensX, lensY, faceZ);
            headGroup.add(visGroup);

            // Outer recessed bezel ring
            const visOuterRing = new THREE.Mesh(
              new THREE.RingGeometry(0.118, 0.152, 40),
              deepBlackMat
            );
            visOuterRing.position.z = 0.004;
            visGroup.add(visOuterRing);

            // Concentric stepped lens barrel rings (matching reference photo's ribbed camera barrel)
            [0.122, 0.102, 0.084].forEach((r, idx) => {
              const stepRing = new THREE.Mesh(
                new THREE.TorusGeometry(r, 0.007, 12, 36),
                new THREE.MeshStandardMaterial({
                  color: idx === 1 ? 0x2c3038 : 0x15171c,
                  roughness: 0.35,
                  metalness: 0.5
                })
              );
              stepRing.position.z = 0.006 - idx * 0.003;
              visGroup.add(stepRing);
            });

            // Curved optical glass lens element
            const visGlassGeo = new THREE.SphereGeometry(0.082, 32, 20, 0, Math.PI * 2, 0, Math.PI * 0.42);
            visGlassGeo.rotateX(Math.PI / 2);
            const visGlass = new THREE.Mesh(visGlassGeo, visibleLensGlassMat);
            visGlass.position.z = -0.022;
            visGroup.add(visGlass);

            // Warm amber/gold inner aperture reflection dot (just like the photo's left lens)
            const visInnerPupil = new THREE.Mesh(
              new THREE.CircleGeometry(0.028, 24),
              new THREE.MeshBasicMaterial({ color: 0x785c38 })
            );
            visInnerPupil.position.z = 0.015;
            visGroup.add(visInnerPupil);

            const visCoreDot = new THREE.Mesh(
              new THREE.CircleGeometry(0.014, 20),
              new THREE.MeshBasicMaterial({ color: 0x111827 })
            );
            visCoreDot.position.z = 0.017;
            visGroup.add(visCoreDot);

            // Specular white highlight dot on glass
            const visGlint = new THREE.Mesh(
              new THREE.CircleGeometry(0.009, 16),
              new THREE.MeshBasicMaterial({ color: 0xdbeafe, transparent: true, opacity: 0.7 })
            );
            visGlint.position.set(-0.022, 0.022, 0.022);
            visGroup.add(visGlint);

            // 2. RIGHT LENS: THERMAL VOx 160x120 1mm f/1.1 CAMERA (x = +0.162)
            const thermGroup = new THREE.Group();
            thermGroup.position.set(rightLensX, lensY, faceZ);
            headGroup.add(thermGroup);

            // Thick matte black annular ring (matching the wide flat black collar in the photo)
            const thermOuterCollarGeo = new THREE.CylinderGeometry(0.150, 0.150, 0.018, 40);
            thermOuterCollarGeo.rotateX(Math.PI / 2);
            const thermOuterCollar = new THREE.Mesh(thermOuterCollarGeo, deepBlackMat);
            thermOuterCollar.position.z = 0.004;
            thermGroup.add(thermOuterCollar);

            // Deep bevel groove around the central Germanium window
            const thermBevel = new THREE.Mesh(
              new THREE.TorusGeometry(0.072, 0.008, 12, 36),
              new THREE.MeshStandardMaterial({ color: 0x07080a, roughness: 0.3 })
            );
            thermBevel.position.z = 0.012;
            thermGroup.add(thermBevel);

            // Flat circular metallic grey Germanium lens window in the center (exact match to photo's right eye)
            const germDiskGeo = new THREE.CylinderGeometry(0.068, 0.068, 0.02, 36);
            germDiskGeo.rotateX(Math.PI / 2);
            const germDisk = new THREE.Mesh(germDiskGeo, germaniumMat);
            germDisk.position.z = 0.006;
            thermGroup.add(germDisk);

            // --------------------------------------------------
            // E. BOTTOM CENTER CIRCULAR MODULE (SMART IR 35m + 6 O'CLOCK GREEN SENSOR)
            // --------------------------------------------------
            const bottomModuleGroup = new THREE.Group();
            bottomModuleGroup.position.set(0, -0.195, faceZ);
            headGroup.add(bottomModuleGroup);

            // Recessed groove ring around the bottom circular plate
            const irGroove = new THREE.Mesh(
              new THREE.TorusGeometry(0.148, 0.006, 12, 40),
              new THREE.MeshStandardMaterial({ color: 0x090a0d, roughness: 0.7 })
            );
            irGroove.position.z = 0.003;
            bottomModuleGroup.add(irGroove);

            // Matte black circular cover plate (IR LEDs: 1 behind IR-pass filter)
            const irPlateGeo = new THREE.CylinderGeometry(0.144, 0.144, 0.014, 40);
            irPlateGeo.rotateX(Math.PI / 2);
            const irPlateMat = new THREE.MeshStandardMaterial({
              color: 0x16181d,
              roughness: 0.48,
              metalness: 0.15
            });
            const irPlate = new THREE.Mesh(irPlateGeo, irPlateMat);
            irPlate.position.z = 0.002;
            bottomModuleGroup.add(irPlate);

            // Small Recessed Cyan-Green / Teal Photodiode Sensor at 6 O'Clock Bottom Edge (Signature Detail in Photo!)
            const sensorSocket = new THREE.Mesh(
              new THREE.CylinderGeometry(0.030, 0.026, 0.018, 24),
              deepBlackMat
            );
            sensorSocket.rotation.x = Math.PI / 2;
            sensorSocket.position.set(0, -0.098, 0.006);
            bottomModuleGroup.add(sensorSocket);

            const greenSensorMat = new THREE.MeshStandardMaterial({
              color: 0x10b981,
              emissive: 0x059669,
              emissiveIntensity: 0.65,
              roughness: 0.15,
              metalness: 0.5
            });
            greenSensors.push(greenSensorMat);

            const greenSensorBead = new THREE.Mesh(
              new THREE.SphereGeometry(0.019, 20, 20),
              greenSensorMat
            );
            greenSensorBead.scale.z = 0.6;
            greenSensorBead.position.set(0, -0.098, 0.012);
            bottomModuleGroup.add(greenSensorBead);

            // Tiny bright specular pupil inside the green sensor
            const greenGlint = new THREE.Mesh(
              new THREE.CircleGeometry(0.006, 12),
              new THREE.MeshBasicMaterial({ color: 0xa7f3d0 })
            );
            greenGlint.position.set(-0.005, -0.093, 0.024);
            bottomModuleGroup.add(greenGlint);

            scene.add(root);
            cctvHeads.push(headGroup);

            return { root, headGroup };
          }

          // ==========================================
          // 6. TWO SIDE CAMERAS (LEFT / RIGHT, VERTICAL CENTER)
          // ==========================================
          const sideCameras = [];
          const sideDefs = [
            { key: 'left', nx: -1, ny: 0 },
            { key: 'right', nx: 1, ny: 0 }
          ];

          sideDefs.forEach((def) => {
            const camObj = createBF2120Camera(0, 0, 0);
            camObj.root.userData.side = def;
            sideCameras.push(camObj);
          });

          function placeSideCameras() {
            const aspect = viewCamera.aspect || 1;
            const vFov = (viewCamera.fov * Math.PI) / 180;
            const camZ = 11.2;
            viewCamera.position.set(0, 0, camZ);
            viewCamera.lookAt(0, 0, 0);

            // Pin to left/right frustum edges, vertically centered.
            const halfH = Math.tan(vFov / 2) * camZ;
            const halfW = halfH * aspect;
            const marginX = halfW * 0.88;
            const scale = Math.min(halfW, halfH) * 0.14;

            sideCameras.forEach((cam) => {
              const def = cam.root.userData.side;
              cam.root.position.set(def.nx * marginX, 0, 0);
              cam.root.scale.setScalar(scale);
              // Slight yaw inward so lenses face the content/cursor area.
              cam.root.rotation.set(0, def.nx * 0.22, 0);
            });
          }

          placeSideCameras();

          // ==========================================
          // 7. FIXED SIDE VIEW (no HUD / presets)
          // ==========================================
          const isTrackingCursor = true;

          // ==========================================
          // 8. CURSOR TRACKING
          // ==========================================
          const mouse = new THREE.Vector2(0, 0);
          const targetPoint = new THREE.Vector3(0, 0, 5.0);
          const smoothTarget = new THREE.Vector3(0, 0, 5.0);

          function updateTargetFromPointer(clientX, clientY) {
            mouse.x = (clientX / window.innerWidth) * 2 - 1;
            mouse.y = -((clientY / window.innerHeight) * 2 - 1);

            targetPoint.x = mouse.x * 8.5;
            targetPoint.y = mouse.y * 5.2;
            targetPoint.z = 5.0;
          }

          window.addEventListener('mousemove', (e) => {
            updateTargetFromPointer(e.clientX, e.clientY);
          });

          window.addEventListener('touchmove', (e) => {
            if (e.touches.length > 0) {
              updateTargetFromPointer(e.touches[0].clientX, e.touches[0].clientY);
            }
          }, { passive: true });

          window.addEventListener('resize', () => {
            resizeRenderer();
          });

          // ==========================================
          // 9. ANIMATION LOOP
          // ==========================================
          const clock = new THREE.Clock();

          function animate() {
            requestAnimationFrame(animate);
            const elapsedTime = clock.getElapsedTime();

            if (isTrackingCursor) {
              smoothTarget.lerp(targetPoint, 0.09);
            }

            cctvHeads.forEach((head) => {
              head.lookAt(smoothTarget);
            });

            const pulse = 0.55 + 0.35 * Math.sin(elapsedTime * 3.5);
            greenSensors.forEach((mat) => {
              mat.emissiveIntensity = pulse;
            });

            renderer.render(scene, viewCamera);
          }

          resizeRenderer();
          animate();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();
